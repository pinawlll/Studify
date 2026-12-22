<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_halaman_catatan(): void
    {
        $this->get('/notes')->assertRedirect('/login');
        $this->get('/notes/create')->assertRedirect('/login');
    }

    public function test_daftar_catatan_menampilkan_empty_state_jika_kosong(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/notes')
            ->assertStatus(200)
            ->assertSee('Belum Ada Catatan Kuliah');
    }

    public function test_pengguna_dapat_membuat_membaca_mengedit_dan_menghapus_catatan(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'Basis Data']);

        // Create
        $createRes = $this->actingAs($user)->post('/notes', [
            'title' => 'Normalisasi Database',
            'course_id' => $course->id,
            'content_markdown' => "## 1NF\n- Atomik",
            'template_type' => 'lecture',
            'tags' => 'basis-data,uts',
        ]);

        $note = Note::where('user_id', $user->id)->first();
        $this->assertNotNull($note);
        $createRes->assertRedirect(route('notes.show', $note));

        // Read
        $this->actingAs($user)->get(route('notes.show', $note))
            ->assertStatus(200)
            ->assertSee('Normalisasi Database')
            ->assertSee('Basis Data')
            ->assertSee('Atomik');
        $this->assertNotNull($note->fresh()->last_opened_at);

        // Update
        $this->actingAs($user)->put(route('notes.update', $note), [
            'title' => 'Normalisasi 1NF-3NF',
            'course_id' => $course->id,
            'content_markdown' => 'Konten diperbarui',
            'tags' => 'uts',
        ])->assertRedirect(route('notes.show', $note));

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Normalisasi 1NF-3NF',
        ]);

        // Soft delete
        $this->actingAs($user)->delete(route('notes.destroy', $note))
            ->assertRedirect(route('notes.index'));
        $this->assertSoftDeleted('notes', ['id' => $note->id]);
    }

    public function test_pin_archive_dan_duplikat_catatan_berfungsi(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id, 'title' => 'Materi 1', 'is_pinned' => false, 'is_archived' => false]);

        $this->actingAs($user)->patch(route('notes.pin', $note))->assertRedirect();
        $this->assertTrue($note->fresh()->is_pinned);

        $this->actingAs($user)->patch(route('notes.archive', $note))->assertRedirect();
        $this->assertTrue($note->fresh()->is_archived);

        $this->actingAs($user)->post(route('notes.duplicate', $note))->assertRedirect();
        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Materi 1 (Salinan)',
        ]);
    }

    public function test_autosave_catatan_berhasil_menyimpan_perubahan(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id, 'title' => 'Draft Awal']);

        $response = $this->actingAs($user)->postJson(route('notes.autosave', $note), [
            'title' => 'Draft Autosave',
            'content_markdown' => 'Isi tersimpan otomatis',
            'course_id' => null,
            'tags' => 'auto',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'saved');

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Draft Autosave',
            'content_markdown' => 'Isi tersimpan otomatis',
        ]);

        // Uji deteksi konflik 409 jika expected_updated_at lebih lama dari server
        $this->actingAs($user)->postJson(route('notes.autosave', $note), [
            'title' => 'Draft Lama Konflik',
            'content_markdown' => 'Jangan menimpa',
            'expected_updated_at' => now()->subHour()->toIso8601String(),
        ])->assertStatus(409)->assertJsonPath('status', 'conflict');
    }

    public function test_pencarian_dan_filter_catatan_berfungsi(): void
    {
        $user = User::factory()->create();
        $courseA = Course::factory()->create(['user_id' => $user->id, 'name' => 'RPL']);
        $courseB = Course::factory()->create(['user_id' => $user->id, 'name' => 'Jaringan']);

        Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courseA->id,
            'title' => 'Catatan Use Case',
            'is_pinned' => true,
            'is_archived' => false,
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courseB->id,
            'title' => 'Catatan Routing OSPF',
            'is_pinned' => false,
            'is_archived' => false,
        ]);

        $this->actingAs($user)->get('/notes?search=Use+Case&course_id=' . $courseA->id . '&pinned=1')
            ->assertStatus(200)
            ->assertSee('Catatan Use Case')
            ->assertDontSee('Catatan Routing OSPF');
    }

    public function test_validasi_menolak_course_id_milik_pengguna_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        $response = $this->actingAs($owner)->from('/notes/create')->post('/notes', [
            'title' => 'Catatan Tidak Sah',
            'course_id' => $otherCourse->id,
        ]);

        $response->assertRedirect('/notes/create')
            ->assertSessionHasErrors('course_id');
    }

    public function test_pengguna_lain_ditolak_403_saat_mengakses_atau_mengubah_catatan(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)->get(route('notes.show', $note))->assertForbidden();
        $this->actingAs($intruder)->get(route('notes.edit', $note))->assertForbidden();
        $this->actingAs($intruder)->put(route('notes.update', $note), ['title' => 'Hack'])->assertForbidden();
        $this->actingAs($intruder)->postJson(route('notes.autosave', $note), ['title' => 'Hack'])->assertForbidden();
        $this->actingAs($intruder)->patch(route('notes.pin', $note))->assertForbidden();
        $this->actingAs($intruder)->patch(route('notes.archive', $note))->assertForbidden();
        $this->actingAs($intruder)->delete(route('notes.destroy', $note))->assertForbidden();
    }
}
