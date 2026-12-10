<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Maria Santos',
            'email' => 'maria@university.edu',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'maria@university.edu')->firstOrFail();
        $this->assertSame('Maria Santos', $user->name);
        $this->assertNotNull($user->settings);
    }

    public function test_registration_requires_terms_and_a_matching_password(): void
    {
        $this->post('/register', [
            'name' => 'Maria Santos',
            'email' => 'maria@university.edu',
            'password' => 'password123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['terms', 'password']);

        $this->assertGuest();
    }
}
