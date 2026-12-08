<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserAndClassManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
    }

    public function test_non_admin_cannot_access_user_or_class_management(): void
    {
        $guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();

        $this->actingAs($guru)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('admin.classes.index'))->assertForbidden();
    }

    public function test_admin_can_crud_user_toggle_status_and_reset_password(): void
    {
        $muridRole = Role::where('name', Role::MURID)->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => 'Siswa Baru',
                'email' => 'siswabaru@pusakamerdeka.id',
                'role_id' => $muridRole->id,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'siswabaru@pusakamerdeka.id')->firstOrFail();
        $this->assertTrue($created->is_active);

        $this->actingAs($this->admin)
            ->patch(route('admin.users.toggle-status', $created))
            ->assertRedirect();
        $this->assertFalse($created->fresh()->is_active);

        $this->actingAs($this->admin)
            ->patch(route('admin.users.reset-password', $created), [
                'password' => 'barupassword123',
                'password_confirmation' => 'barupassword123',
            ])
            ->assertRedirect();
        $this->assertTrue(Hash::check('barupassword123', $created->fresh()->password));

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_cannot_delete_or_deactivate_own_account(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.users.toggle-status', $this->admin))
            ->assertSessionHasErrors('error');

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertSessionHasErrors('error');

        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_admin_can_create_class_assign_members_and_move_student(): void
    {
        $classA = SchoolClass::where('name', 'VIII-A')->firstOrFail();
        $murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.classes.store'), [
                'name' => 'VIII-B',
                'grade_level' => 'VIII',
                'academic_year' => '2026/2027',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $classB = SchoolClass::where('name', 'VIII-B')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.classes.students.move', [$classA, $murid]), [
                'target_class_id' => $classB->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('class_user', ['class_id' => $classA->id, 'user_id' => $murid->id]);
        $this->assertDatabaseHas('class_user', ['class_id' => $classB->id, 'user_id' => $murid->id]);
    }
}
