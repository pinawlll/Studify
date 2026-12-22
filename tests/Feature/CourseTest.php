<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_halaman_mata_kuliah(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/courses/create')->assertRedirect('/login');
    }

    public function test_daftar_mata_kuliah_menampilkan_empty_state_jika_belum_ada_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/courses');

        $response->assertStatus(200)
            ->assertSee('Belum Ada Mata Kuliah');
    }

    public function test_pengguna_dapat_menambah_mata_kuliah_baru(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/courses', [
            'name' => 'Pemrograman Web Lanjut',
            'code' => 'SI-502',
            'lecturer' => 'Dr. Ahmad Fauzi',
            'credits' => 3,
            'room' => 'Lab 1',
            'semester' => 5,
            'icon_emoji' => '💻',
            'color_tag' => 'teal',
            'overview_markdown' => 'Membahas arsitektur web modern.',
        ]);

        $course = Course::where('user_id', $user->id)->first();
        $this->assertNotNull($course);

        $response->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'user_id' => $user->id,
            'name' => 'Pemrograman Web Lanjut',
            'code' => 'SI-502',
            'credits' => 3,
            'semester' => 5,
        ]);
    }

    public function test_validasi_input_mata_kuliah_menolak_data_tidak_valid(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/courses/create')->post('/courses', [
            'name' => '',
            'code' => 'INVALID@CODE!',
            'credits' => 12,
            'semester' => 20,
        ]);

        $response->assertRedirect('/courses/create')
            ->assertSessionHasErrors(['name', 'code', 'credits', 'semester']);
    }

    public function test_pengguna_dapat_mengedit_mata_kuliah_miliknya(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Basis Data',
            'credits' => 2,
        ]);

        $response = $this->actingAs($user)->put(route('courses.update', $course), [
            'name' => 'Basis Data Lanjut',
            'code' => 'SI-305',
            'lecturer' => 'Ibu Siti Aminah',
            'credits' => 4,
            'semester' => 3,
        ]);

        $response->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Basis Data Lanjut',
            'credits' => 4,
        ]);
    }

    public function test_pengguna_dapat_mengarsipkan_dan_memulihkan_mata_kuliah(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        $this->actingAs($user)->patch(route('courses.archive', $course))->assertRedirect();
        $this->assertTrue($course->fresh()->is_archived);

        $this->actingAs($user)->patch(route('courses.archive', $course))->assertRedirect();
        $this->assertFalse($course->fresh()->is_archived);
    }

    public function test_hapus_mata_kuliah_tetap_menjaga_catatan_dan_tugas_via_null_on_delete(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id]);

        $note = Note::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);
        $task = Task::factory()->create(['user_id' => $user->id, 'course_id' => $course->id]);

        $response = $this->actingAs($user)->delete(route('courses.destroy', $course));

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->assertNull($note->fresh()->course_id);
        $this->assertNull($task->fresh()->course_id);
    }

    public function test_detail_course_workspace_menampilkan_ringkasan_relasi(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Tata Kelola TI',
            'code' => 'SI-501',
        ]);

        Note::factory()->create(['user_id' => $user->id, 'course_id' => $course->id, 'title' => 'Catatan COBIT 2019']);
        Task::factory()->create(['user_id' => $user->id, 'course_id' => $course->id, 'title' => 'Resume Audit TI', 'status' => 'done']);
        Schedule::factory()->create(['user_id' => $user->id, 'course_id' => $course->id, 'title' => 'Kuliah Tata Kelola', 'is_active' => true]);
        Material::factory()->create(['user_id' => $user->id, 'course_id' => $course->id, 'title' => 'Modul Pertemuan 1']);

        $response = $this->actingAs($user)->get(route('courses.show', $course));

        $response->assertStatus(200)
            ->assertSee('Tata Kelola TI')
            ->assertSee('Catatan COBIT 2019')
            ->assertSee('Resume Audit TI')
            ->assertSee('Kuliah Tata Kelola')
            ->assertSee('Modul Pertemuan 1')
            ->assertSee('1 / 1 selesai (100%)');
    }

    public function test_pencarian_dan_filter_semester_serta_status_berfungsi(): void
    {
        $user = User::factory()->create();

        Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Algoritma Pemrograman',
            'semester' => 1,
            'is_archived' => false,
        ]);

        Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Kecerdasan Buatan',
            'semester' => 5,
            'is_archived' => false,
        ]);

        Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Pengantar Teknologi',
            'semester' => 1,
            'is_archived' => true,
        ]);

        $this->actingAs($user)->get('/courses?search=Kecerdasan&semester=5&status=active')
            ->assertStatus(200)
            ->assertSee('Kecerdasan Buatan')
            ->assertDontSee('Algoritma Pemrograman')
            ->assertDontSee('Pengantar Teknologi');

        $this->actingAs($user)->get('/courses?status=archived')
            ->assertStatus(200)
            ->assertSee('Pengantar Teknologi')
            ->assertDontSee('Kecerdasan Buatan');
    }

    public function test_pengguna_lain_ditolak_403_saat_mengakses_atau_mengubah_mata_kuliah(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($intruder)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($intruder)->put(route('courses.update', $course), ['name' => 'Diretas'])->assertForbidden();
        $this->actingAs($intruder)->patch(route('courses.pin', $course))->assertForbidden();
        $this->actingAs($intruder)->patch(route('courses.archive', $course))->assertForbidden();
        $this->actingAs($intruder)->delete(route('courses.destroy', $course))->assertForbidden();
    }
}
