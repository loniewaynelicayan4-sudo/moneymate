<?php

namespace App\Services;

use App\Models\GoogleCalendarEvent;
use App\Models\User;
use App\Models\UserGoogleAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleCalendarService
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const EVENTS_URL = 'https://www.googleapis.com/calendar/v3/calendars/primary/events';

    /**
     * Sync recent transactions as all-day Google Calendar events.
     */
    public function syncTransactions(User $user, int $days = 30): int
    {
        $account = $user->googleAccount;

        if ($account === null) {
            throw new RuntimeException('No Google account is linked.');
        }

        $token = $this->validAccessToken($account);
        $synced = 0;

        $user->transactions()
            ->whereDate('occurred_on', '>=', now()->subDays($days)->toDateString())
            ->chunkById(50, function ($transactions) use ($user, $token, &$synced): void {
                foreach ($transactions as $transaction) {
                    $exists = GoogleCalendarEvent::query()
                        ->where('user_id', $user->id)
                        ->where('transaction_id', $transaction->id)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $response = Http::withToken($token)
                        ->connectTimeout(5)
                        ->timeout(10)
                        ->post(self::EVENTS_URL, [
                            'summary' => sprintf(
                                '%s %s — %s',
                                $transaction->type->sign(),
                                $transaction->type->label(),
                                $transaction->description ?: 'MoneyMate transaction',
                            ),
                            'description' => sprintf(
                                'Recorded in MoneyMate. Amount: %s%s.',
                                $transaction->currency,
                                number_format((float) $transaction->amount, 2),
                            ),
                            'start' => ['date' => $transaction->occurred_on->toDateString()],
                            'end' => ['date' => $transaction->occurred_on->copy()->addDay()->toDateString()],
                        ])
                        ->throw();

                    $eventId = $response->json('id');

                    if (! is_string($eventId) || $eventId === '') {
                        continue;
                    }

                    GoogleCalendarEvent::query()->create([
                        'user_id' => $user->id,
                        'transaction_id' => $transaction->id,
                        'google_event_id' => $eventId,
                        'synced_at' => now(),
                    ]);

                    $synced++;
                }
            });

        return $synced;
    }

    private function validAccessToken(UserGoogleAccount $account): string
    {
        if ($account->token_expires_at?->isFuture() && is_string($account->access_token) && $account->access_token !== '') {
            return $account->access_token;
        }

        if (! is_string($account->refresh_token) || $account->refresh_token === '') {
            throw new RuntimeException('Google account needs to be reconnected.');
        }

        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! is_string($clientId) || $clientId === '' || ! is_string($clientSecret) || $clientSecret === '') {
            throw new RuntimeException('Google Calendar is not configured.');
        }

        $response = Http::asForm()
            ->connectTimeout(5)
            ->timeout(10)
            ->post(self::TOKEN_URL, [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'refresh_token' => $account->refresh_token,
                'grant_type' => 'refresh_token',
            ])
            ->throw();

        $accessToken = (string) $response->json('access_token');

        if ($accessToken === '') {
            throw new RuntimeException('Google did not return an access token.');
        }

        $account->update([
            'access_token' => $accessToken,
            'token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600)),
        ]);

        return $accessToken;
    }
}
