<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_staff_picker_does_not_expose_staff_emails(): void
    {
        $staff = User::factory()->create([
            'name' => 'Anshika Khola',
            'email' => 'private-staff@example.com',
            'role' => 'staff',
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Anshika')
            ->assertDontSee($staff->email);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'login_as' => 'staff',
            'staff_id' => $user->id,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'login_as' => 'staff',
            'staff_id' => $user->id,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_admins_can_authenticate_only_through_admin_mode(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'login_as' => 'admin',
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_staff_cannot_authenticate_through_admin_mode(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->post('/login', [
            'login_as' => 'admin',
            'email' => $staff->email,
            'password' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_inactive_staff_cannot_authenticate(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'is_active' => false]);

        $this->post('/login', [
            'login_as' => 'staff',
            'staff_id' => $staff->id,
            'password' => 'password',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
