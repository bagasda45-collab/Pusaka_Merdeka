<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use App\Models\UserNotification;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SystemManagementSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PhaseSixSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(SystemManagementSeeder::class);

        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_admin_analytics_csv_export_and_audit_log_work_with_strict_rbac(): void
    {
        $this->actingAs($this->murid)->get(route('admin.analytics.index'))->assertForbidden();
        $this->actingAs($this->murid)->get(route('admin.audit-logs.index'))->assertForbidden();
        $this->actingAs($this->murid)->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($this->guru)->get(route('admin.analytics.index'))->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('Analitik & Laporan Platform', false);

        $csv = $this->actingAs($this->admin)
            ->get(route('admin.analytics.export'))
            ->assertOk();

        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'analytics.exported',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('analytics.exported');
    }

    public function test_guru_can_view_and_export_class_report(): void
    {
        $this->actingAs($this->murid)->get(route('guru.reports.index'))->assertForbidden();

        $this->actingAs($this->guru)
            ->get(route('guru.reports.index'))
            ->assertOk()
            ->assertSee('Laporan Perkembangan Murid');

        $classA = SchoolClass::where('name', 'VIII-A')->firstOrFail();
        $csv = $this->actingAs($this->guru)
            ->get(route('guru.reports.export', ['class_id' => $classA->id]))
            ->assertOk();

        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }

    public function test_announcements_create_notifications_and_users_can_mark_read(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Jadwal Ujian Pancasila',
                'body' => 'Ujian tengah semester dimulai Senin depan.',
                'target_role' => 'murid',
                'is_pinned' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', [
            'title' => 'Jadwal Ujian Pancasila',
            'target_role' => 'murid',
        ]);

        $notif = UserNotification::where('user_id', $this->murid->id)
            ->where('title', 'Pengumuman: Jadwal Ujian Pancasila')
            ->firstOrFail();

        $this->assertNull($notif->read_at);

        // Other user cannot mark someone else's notification read
        $this->actingAs($this->guru)
            ->post(route('notifications.read', $notif))
            ->assertForbidden();

        $this->actingAs($this->murid)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Jadwal Ujian Pancasila');

        $this->actingAs($this->murid)
            ->post(route('notifications.read', $notif))
            ->assertRedirect();

        $this->assertNotNull($notif->fresh()->read_at);

        $this->actingAs($this->murid)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, UserNotification::where('user_id', $this->murid->id)->whereNull('read_at')->count());
    }

    public function test_admin_can_update_settings_and_user_can_update_profile_and_password(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.settings.update'), [
                'settings' => [
                    'site_name' => 'Pusaka Merdeka Pro',
                    'academic_year' => '2026/2027 Genap',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'Pusaka Merdeka Pro']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'settings.updated']);

        $this->actingAs($this->murid)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Profil Pengguna');

        $this->actingAs($this->murid)
            ->patch(route('profile.update'), [
                'name' => 'Murid Nusantara',
                'email' => $this->murid->email,
            ])
            ->assertRedirect();

        $this->assertSame('Murid Nusantara', $this->murid->fresh()->name);

        // Wrong current password rejected
        $this->actingAs($this->murid)
            ->patch(route('profile.password'), [
                'current_password' => 'wrongpass',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password');

        // Valid current password accepted
        $this->actingAs($this->murid)
            ->patch(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newpassword123', $this->murid->fresh()->password));
        $this->assertDatabaseHas('audit_logs', ['action' => 'profile.password_changed']);
    }
}
