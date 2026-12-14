<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_management_is_admin_only(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->assertTrue($staff->is_active);

        $this->actingAs($staff)
            ->get(route('staff.index'))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('staff.index'))
            ->assertOk();
    }

    public function test_admin_can_create_staff_but_cannot_assign_admin_role_from_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('staff.store'), [
                'name' => 'New Team Member',
                'email' => 'member@example.com',
                'password' => 'Staff123@',
                'password_confirmation' => 'Staff123@',
                'is_active' => '1',
                'role' => 'admin',
            ])
            ->assertRedirect(route('staff.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'member@example.com')->firstOrFail();

        $this->assertSame('staff', $created->role);
        $this->assertTrue($created->is_active);
        $this->assertTrue(password_verify('Staff123@', $created->password));
    }

    public function test_non_staff_users_cannot_be_managed_through_staff_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('staff.edit', $admin))
            ->assertNotFound();
    }

    public function test_staff_list_renders_staff_and_delete_confirmation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create([
            'name' => 'Mika Reyes',
            'role' => 'staff',
        ]);

        $this->actingAs($admin)
            ->get(route('staff.index'))
            ->assertOk()
            ->assertSee('Mika Reyes')
            ->assertSee('Delete Account')
            ->assertSee(route('staff.destroy', $staff), false);
    }

    public function test_staff_form_uses_multipart_uploads(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('staff.create'))
            ->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee('Choose Photo');
    }

    public function test_staff_with_sales_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        Sale::create([
            'user_id' => $staff->id,
            'transaction_number' => 'LC-STAFF-TEST-1',
            'total_amount' => 125.00,
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->from(route('staff.index'))
            ->delete(route('staff.destroy', $staff))
            ->assertRedirect(route('staff.index'))
            ->assertSessionHas('error', 'This staff has recorded transactions. Deactivate the account instead.');

        $this->assertNotNull($staff->fresh());
    }

    public function test_inactive_authenticated_user_is_logged_out_by_role_middleware(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'is_active' => false]);

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
    }
}
