<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Pusaka Merdeka');
        $this->get('/tentang')->assertOk()->assertSee('Tentang Pusaka Merdeka');
        $this->get('/login')->assertOk()->assertSee('Masuk ke Pusaka Merdeka');
    }

    public function test_guests_are_redirected_from_dashboards(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/guru/dashboard')->assertRedirect('/login');
        $this->get('/murid/dashboard')->assertRedirect('/login');
    }

    public function test_users_login_and_are_redirected_by_role(): void
    {
        $this->post('/login', [
            'email' => 'admin@pusakamerdeka.id',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'guru@pusakamerdeka.id',
            'password' => 'password',
        ])->assertRedirect('/guru/dashboard');

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'murid@pusakamerdeka.id',
            'password' => 'password',
        ])->assertRedirect('/murid/dashboard');
    }

    public function test_rbac_blocks_unauthorized_role_access(): void
    {
        $murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();

        $this->actingAs($murid)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($murid)
            ->get('/guru/dashboard')
            ->assertForbidden();

        $this->actingAs($murid)
            ->get('/murid/dashboard')
            ->assertOk();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $muridRole = Role::where('name', Role::MURID)->firstOrFail();
        User::create([
            'name' => 'Murid Nonaktif',
            'email' => 'nonaktif@pusakamerdeka.id',
            'password' => 'password',
            'role_id' => $muridRole->id,
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'nonaktif@pusakamerdeka.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_register_page_renders_and_enforces_school_email_and_class(): void
    {
        $class = SchoolClass::create([
            'name' => 'XI PPLG 1',
            'grade_level' => 'XI',
            'academic_year' => '2026/2027',
            'is_active' => true,
        ]);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar Akun Murid')
            ->assertSee('@smkwikrama.sch.id');

        // Reject non-school email
        $this->post('/register', [
            'name' => 'Siswa Umum',
            'email' => 'siswa@gmail.com',
            'class_id' => $class->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        // Reject missing class_id
        $this->post('/register', [
            'name' => 'Siswa Tanpa Kelas',
            'email' => 'tanpakelas@smkwikrama.sch.id',
            'class_id' => '',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('class_id');

        // Accept valid school email and class
        $this->post('/register', [
            'name' => 'Bagas Pratama',
            'email' => 'Bagas.Pratama@SMKWikrama.sch.id',
            'class_id' => $class->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/murid/dashboard');

        $this->assertAuthenticated();
        $user = User::where('email', 'bagas.pratama@smkwikrama.sch.id')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole(Role::MURID));
        $this->assertTrue($user->classes()->where('classes.id', $class->id)->exists());
    }
}
