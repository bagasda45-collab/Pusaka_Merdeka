<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::where('email', 'admin@pusakamerdeka.id')->firstOrFail();
        $this->guru = User::where('email', 'guru@pusakamerdeka.id')->firstOrFail();
        $this->murid = User::where('email', 'murid@pusakamerdeka.id')->firstOrFail();
    }

    public function test_admin_can_create_chapter_and_material(): void
    {
        $subject = DB::table('subjects')->first();

        $this->actingAs($this->admin)
            ->post(route('admin.chapters.store'), [
                'subject_id' => $subject->id,
                'title' => 'Hak dan Kewajiban Warga Negara',
                'description' => 'Memahami hak serta kewajiban konstitusional.',
                'sort_order' => 3,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.chapters.index'));

        $chapter = Chapter::where('title', 'Hak dan Kewajiban Warga Negara')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.materials.store'), [
                'chapter_id' => $chapter->id,
                'title' => 'Kewajiban Menaati Hukum',
                'summary' => 'Contoh penerapan kewajiban warga negara.',
                'content' => 'Setiap warga negara wajib menjunjung hukum dan pemerintahan.',
                'sort_order' => 1,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.materials.index'));

        $this->assertDatabaseHas('materials', [
            'chapter_id' => $chapter->id,
            'title' => 'Kewajiban Menaati Hukum',
            'is_published' => true,
        ]);
    }

    public function test_guru_can_manage_own_material_but_cannot_edit_others(): void
    {
        $guruRole = Role::where('name', Role::GURU)->firstOrFail();
        $otherGuru = User::create([
            'name' => 'Guru Lain',
            'email' => 'gurulain@pusakamerdeka.id',
            'password' => 'password',
            'role_id' => $guruRole->id,
            'is_active' => true,
        ]);

        $guruMaterial = Material::where('created_by', $this->guru->id)->firstOrFail();

        $this->actingAs($this->guru)
            ->get(route('guru.materials.edit', $guruMaterial))
            ->assertOk();

        $this->actingAs($otherGuru)
            ->get(route('guru.materials.edit', $guruMaterial))
            ->assertForbidden();

        $this->actingAs($otherGuru)
            ->delete(route('guru.materials.destroy', $guruMaterial))
            ->assertForbidden();
    }

    public function test_guru_can_view_assigned_class_and_students(): void
    {
        $class = SchoolClass::where('name', 'VIII-A')->firstOrFail();

        $this->actingAs($this->guru)
            ->get(route('guru.classes.show', $class))
            ->assertOk()
            ->assertSee($this->murid->name);
    }

    public function test_murid_sees_only_published_materials_and_can_mark_complete(): void
    {
        $chapter = Chapter::firstOrFail();

        $draftMaterial = Material::create([
            'chapter_id' => $chapter->id,
            'created_by' => $this->guru->id,
            'title' => 'Materi Draft Rahasia',
            'slug' => 'materi-draft-rahasia',
            'content' => 'Belum siap dipublikasikan.',
            'sort_order' => 99,
            'is_published' => false,
        ]);

        $publishedMaterial = Material::where('is_published', true)->firstOrFail();

        $this->actingAs($this->murid)
            ->get(route('murid.materials.index'))
            ->assertOk()
            ->assertSee($publishedMaterial->title)
            ->assertDontSee($draftMaterial->title);

        $this->actingAs($this->murid)
            ->get(route('murid.materials.show', $draftMaterial))
            ->assertNotFound();

        $this->actingAs($this->murid)
            ->post(route('murid.materials.complete', $publishedMaterial))
            ->assertRedirect();

        $this->assertDatabaseHas('material_progress', [
            'user_id' => $this->murid->id,
            'material_id' => $publishedMaterial->id,
        ]);
    }

    public function test_uploaded_material_image_is_served_via_media_route(): void
    {
        Storage::fake('public');
        $material = Material::where('is_published', true)->firstOrFail();

        $file = UploadedFile::fake()->create('ilustrasi-pancasila.jpg', 120, 'image/jpeg');

        $this->actingAs($this->admin)
            ->put(route('admin.materials.update', $material), [
                'chapter_id' => $material->chapter_id,
                'title' => $material->title,
                'summary' => $material->summary,
                'content' => $material->content,
                'sort_order' => $material->sort_order,
                'is_published' => '1',
                'attachments' => [$file],
            ])
            ->assertRedirect();

        $attachment = MaterialAttachment::where('material_id', $material->id)->firstOrFail();

        $this->actingAs($this->murid)
            ->get(route('media.attachments.show', $attachment))
            ->assertOk();
    }
}
