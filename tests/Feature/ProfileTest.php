<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_details_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Lonie Licayan',
                'email' => 'lonie@university.edu',
                'student_id' => '2023-00123',
                'school' => 'CIT University',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Lonie Licayan',
            'email' => 'lonie@university.edu',
            'student_id' => '2023-00123',
        ]);
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_account_can_be_deleted_with_the_correct_password(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $transaction = Transaction::factory()->for($user)->create();
        $category = $user->categories()->create([
            'name' => 'Rent',
            'type' => TransactionType::Expense,
        ]);
        $budget = Budget::factory()->for($user)->for($category)->create();
        $user->setting();
        $originalEmail = $user->email;

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('login'));

        $this->assertSoftDeleted($user);
        $this->assertSoftDeleted($transaction);
        $this->assertSoftDeleted($category);
        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
        $this->assertDatabaseMissing('user_settings', ['user_id' => $user->id]);
        $this->assertNotSame($originalEmail, $user->withTrashed()->find($user->id)->email);
        $this->assertGuest();
    }

    public function test_account_is_not_deleted_with_the_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)
            ->followingRedirects()
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'wrong-password'])
            ->assertOk()
            ->assertSee('id="delete-profile-dialog" open', false)
            ->assertSee('Your password is incorrect.');

        $this->assertNotSoftDeleted($user);
    }
}
