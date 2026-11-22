<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-splash', false)
            ->assertSee('splash-screen', false);
    }

    public function test_users_can_authenticate(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_pages_expose_a_logout_control(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Log out');
    }

    public function test_dashboard_includes_the_splash_screen_on_first_visit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-splash', false)
            ->assertSee('data-splash-progress', false)
            ->assertSee('aria-busy="true"', false)
            ->assertSee('splash-mark', false)
            ->assertSee('Getting your workspace ready');
    }

    public function test_dashboard_splash_does_not_reappear_later_in_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-splash', false);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('data-splash', false);
    }

    public function test_regular_authenticated_pages_do_not_include_the_splash_screen(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertOk()
            ->assertDontSee('data-splash', false);
    }

    public function test_secondary_auth_pages_do_not_include_the_splash_screen(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertDontSee('data-splash', false);
    }

    public function test_login_uses_a_workspace_splash_message(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Opening your workspace');
    }

    public function test_logout_uses_a_signing_out_splash_message(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Signing you out');
    }
}
