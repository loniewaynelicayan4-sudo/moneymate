<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        config()->set('services.google.client_id', 'google-client-id');
        config()->set('services.google.client_secret', 'google-client-secret');
    }

    public function test_the_redirect_builds_a_google_authorization_url(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('google.redirect'));

        $response->assertRedirect();

        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);

        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

        $this->assertSame('google-client-id', $query['client_id']);
        $this->assertSame(route('google.callback'), $query['redirect_uri']);
        $this->assertSame('code', $query['response_type']);
        $this->assertSame('openid email profile https://www.googleapis.com/auth/calendar.events', $query['scope']);
        $this->assertSame($this->app['session.store']->get('google_oauth_state'), $query['state']);
    }

    public function test_the_callback_exchanges_the_code_and_stores_the_linked_account(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'access-token',
                'refresh_token' => 'refresh-token',
                'expires_in' => 3600,
                'scope' => 'openid email profile',
            ]),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-123',
                'email' => 'student@gmail.com',
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['google_oauth_state' => 'state-123'])
            ->get(route('google.callback', ['state' => 'state-123', 'code' => 'code-123']))
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHas('status', 'Google account linked.');

        $this->assertDatabaseHas('user_google_accounts', [
            'user_id' => $user->id,
            'google_id' => 'google-123',
            'email' => 'student@gmail.com',
        ]);

        $account = $user->googleAccount()->firstOrFail();

        $this->assertSame('access-token', $account->access_token);
        $this->assertSame('refresh-token', $account->refresh_token);
        $this->assertSame(['openid', 'email', 'profile'], $account->scopes);

        Http::assertSent(fn ($request) => $request->url() === 'https://oauth2.googleapis.com/token'
            && $request['code'] === 'code-123');
        Http::assertSent(fn ($request) => $request->url() === 'https://www.googleapis.com/oauth2/v3/userinfo');
    }

    public function test_a_mismatched_state_is_rejected_without_calling_google(): void
    {
        Http::preventStrayRequests();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['google_oauth_state' => 'expected-state'])
            ->get(route('google.callback', ['state' => 'wrong-state', 'code' => 'code-123']))
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHas('status', fn (string $status) => str_contains($status, 'could not be verified'));

        $this->assertDatabaseCount('user_google_accounts', 0);

        Http::assertNothingSent();
    }

    public function test_a_user_can_disconnect_their_google_account(): void
    {
        $user = User::factory()->create();

        $user->googleAccount()->create([
            'google_id' => 'google-123',
            'email' => 'student@gmail.com',
            'access_token' => 'access-token',
        ]);

        $this->actingAs($user)
            ->post(route('google.disconnect'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Google account disconnected.');

        $this->assertDatabaseCount('user_google_accounts', 0);
    }

    public function test_missing_google_credentials_shows_a_configuration_message(): void
    {
        config()->set('services.google.client_id', null);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('google.redirect'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Google sign-in is not configured yet.');
    }
}
