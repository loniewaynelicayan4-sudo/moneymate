<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleCalendarSyncTest extends TestCase
{
    use RefreshDatabase;

    private const EVENTS_URL = 'https://www.googleapis.com/calendar/v3/calendars/primary/events';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        config()->set('services.google.client_id', 'google-client-id');
        config()->set('services.google.client_secret', 'google-client-secret');
    }

    public function test_recent_transactions_are_synced_once_and_never_duplicated(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::EVENTS_URL => Http::response(['id' => 'event-1'], 200),
        ]);

        $user = $this->userWithLinkedGoogleAccount();
        Transaction::factory()->for($user)->create([
            'description' => 'Lunch',
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->post(route('google.calendar.sync'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Synced 1 transaction(s) to Google Calendar.');

        $this->assertDatabaseHas('google_calendar_events', [
            'user_id' => $user->id,
            'google_event_id' => 'event-1',
        ]);

        $this->actingAs($user->fresh())
            ->post(route('google.calendar.sync'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Synced 0 transaction(s) to Google Calendar.');

        $this->assertDatabaseCount('google_calendar_events', 1);
        Http::assertSentCount(1);
    }

    public function test_an_expired_access_token_is_refreshed_before_syncing(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'refreshed-token',
                'expires_in' => 3600,
            ]),
            self::EVENTS_URL => Http::response(['id' => 'event-2'], 200),
        ]);

        $user = $this->userWithLinkedGoogleAccount(['token_expires_at' => now()->subMinute()]);
        Transaction::factory()->for($user)->create(['occurred_on' => now()->toDateString()]);

        $this->actingAs($user)
            ->post(route('google.calendar.sync'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Synced 1 transaction(s) to Google Calendar.');

        $this->assertSame('refreshed-token', $user->googleAccount()->firstOrFail()->access_token);
        $this->assertTrue($user->googleAccount()->firstOrFail()->token_expires_at->isFuture());

        Http::assertSent(fn ($request) => $request->url() === 'https://oauth2.googleapis.com/token'
            && $request['grant_type'] === 'refresh_token');
        Http::assertSent(fn ($request) => $request->url() === self::EVENTS_URL
            && $request->hasHeader('Authorization', 'Bearer refreshed-token'));
    }

    public function test_syncing_requires_a_linked_google_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('google.calendar.sync'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Connect Google before syncing your calendar.');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function userWithLinkedGoogleAccount(array $overrides = []): User
    {
        $user = User::factory()->create();

        $user->googleAccount()->create(array_merge([
            'google_id' => 'google-123',
            'email' => 'student@gmail.com',
            'access_token' => 'access-token',
            'refresh_token' => 'refresh-token',
            'token_expires_at' => now()->addHour(),
            'scopes' => ['openid', 'email', 'profile', 'https://www.googleapis.com/auth/calendar.events'],
        ], $overrides));

        return $user;
    }
}
