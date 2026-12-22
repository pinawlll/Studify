<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_materi(): void
    {
        $this->get('/materials')->assertRedirect('/login');
        $this->get('/materials/create')->assertRedirect('/login');
    }

    public function test_pengguna_dapat_melihat_daftar_dan_mengunggah_materi_pdf(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'Pemrograman Web']);

        $file = UploadedFile::fake()->create('modul-1.pdf', 500, 'application/pdf');

        $response = $this->actingAs($user)->post('/materials', [
            'title' => 'Modul Pertemuan 1',
            'description' => 'Pengenalan Laravel',
            'course_id' => $course->id,
            'type' => 'file',
            'material_category' => 'modul',
            'file' => $file,
            'tags' => 'laravel,modul',
        ]);

        $material = Material::where('user_id', $user->id)->first();
        $this->assertNotNull($material);
        $response->assertRedirect(route('materials.show', $material));
        Storage::disk('local')->assertExists($material->file_path);

        $this->actingAs($user)->get('/materials')
            ->assertStatus(200)
            ->assertSee('Modul Pertemuan 1');

        $this->actingAs($user)->get(route('courses.show', $course))
            ->assertStatus(200)
            ->assertSee('Modul Pertemuan 1');
    }

    public function test_validasi_menolak_file_berbahaya_ukuran_lebih_dari_10mb_dan_course_orang_lain(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        // File PHP berbahaya
        $phpFile = UploadedFile::fake()->create('shell.php', 50, 'application/x-httpd-php');
        $this->actingAs($owner)->from('/materials/create')->post('/materials', [
            'title' => 'File Berbahaya',
            'course_id' => $otherCourse->id,
            'type' => 'file',
            'material_category' => 'lainnya',
            'file' => $phpFile,
        ])->assertRedirect('/materials/create')->assertSessionHasErrors(['file', 'course_id']);

        // File > 10 MB
        $hugeFile = UploadedFile::fake()->create('besar.pdf', 11000, 'application/pdf');
        $this->actingAs($owner)->from('/materials/create')->post('/materials', [
            'title' => 'File Terlalu Besar',
            'type' => 'file',
            'material_category' => 'modul',
            'file' => $hugeFile,
        ])->assertRedirect('/materials/create')->assertSessionHasErrors('file');
    }

    public function test_pengguna_dapat_edit_ganti_file_unduh_dan_hapus_materi(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $oldFile = UploadedFile::fake()->create('lama.pdf', 200, 'application/pdf');

        $this->actingAs($user)->post('/materials', [
            'title' => 'Slide Lama',
            'type' => 'file',
            'material_category' => 'slide',
            'file' => $oldFile,
        ]);

        $material = Material::where('user_id', $user->id)->firstOrFail();
        $oldPath = $material->file_path;
        Storage::disk('local')->assertExists($oldPath);

        // Download
        $download = $this->actingAs($user)->get(route('materials.download', $material));
        $download->assertStatus(200);
        $this->assertEquals('nosniff', $download->headers->get('X-Content-Type-Options'));

        // Ganti file
        $newFile = UploadedFile::fake()->create('baru.pdf', 300, 'application/pdf');
        $this->actingAs($user)->put(route('materials.update', $material), [
            'title' => 'Slide Baru',
            'type' => 'file',
            'material_category' => 'slide',
            'file' => $newFile,
        ])->assertRedirect(route('materials.show', $material));

        $material->refresh();
        $this->assertEquals('Slide Baru', $material->title);
        $this->assertNotEquals($oldPath, $material->file_path);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($material->file_path);

        // Hapus materi & file fisik
        $newPath = $material->file_path;
        $this->actingAs($user)->delete(route('materials.destroy', $material))
            ->assertRedirect(route('materials.index'));
        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
        Storage::disk('local')->assertMissing($newPath);
    }

    public function test_proteksi_idor_menolak_akses_pengguna_lain_dan_integrasi_dashboard(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $file = UploadedFile::fake()->create('rahasia.pdf', 100, 'application/pdf');
        $this->actingAs($owner)->post('/materials', [
            'title' => 'Materi Rahasia',
            'type' => 'file',
            'material_category' => 'jurnal',
            'file' => $file,
        ]);

        $material = Material::where('user_id', $owner->id)->firstOrFail();

        $this->actingAs($intruder)->get(route('materials.show', $material))->assertForbidden();
        $this->actingAs($intruder)->get(route('materials.edit', $material))->assertForbidden();
        $this->actingAs($intruder)->get(route('materials.download', $material))->assertForbidden();
        $this->actingAs($intruder)->get(route('materials.preview', $material))->assertForbidden();
        $this->actingAs($intruder)->patch(route('materials.pin', $material))->assertForbidden();
        $this->actingAs($intruder)->delete(route('materials.destroy', $material))->assertForbidden();

        // Dashboard Quick Access Materi aktif
        $this->actingAs($owner)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee(route('materials.index'));
    }
}
