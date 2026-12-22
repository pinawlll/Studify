<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_menggunakan_pencarian_cepat(): void
    {
        $this->get('/search/quick?q=Test')->assertRedirect('/login');
    }

    public function test_pencarian_global_lintas_5_modul_dan_url_akurat(): void
    {
        $user = User::factory()->create();

        $course = Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Studify Arsitektur',
            'code' => 'SI-505',
            'is_archived' => false,
        ]);

        $note = Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Studify Blade Catatan',
            'content_markdown' => 'Isi tentang arsitektur',
            'is_archived' => false,
        ]);

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Studify Tugas Akhir',
        ]);

        $schedule = Schedule::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Studify Jadwal Ujian',
        ]);

        $material = Material::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Studify Modul PDF',
            'type' => 'file',
        ]);

        $studyPlan = StudyPlan::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Studify Sesi Belajar',
            'target_notes' => 'Review materi arsitektur',
        ]);

        $response = $this->actingAs($user)->getJson('/search/quick?q=Studify');

        $response->assertStatus(200)
            ->assertJsonPath('count', 6)
            ->assertJsonFragment(['type' => 'course', 'url' => route('courses.show', $course)])
            ->assertJsonFragment(['type' => 'note', 'url' => route('notes.show', $note)])
            ->assertJsonFragment(['type' => 'task', 'url' => route('tasks.show', $task)])
            ->assertJsonFragment(['type' => 'schedule', 'url' => route('schedules.show', $schedule)])
            ->assertJsonFragment(['type' => 'material', 'url' => route('materials.show', $material)])
            ->assertJsonFragment(['type' => 'study_plan', 'url' => route('study-planner.show', $studyPlan)]);

        $this->assertArrayHasKey('Mata Kuliah', $response->json('grouped'));
        $this->assertArrayHasKey('Catatan', $response->json('grouped'));
        $this->assertArrayHasKey('Tugas', $response->json('grouped'));
        $this->assertArrayHasKey('Jadwal', $response->json('grouped'));
        $this->assertArrayHasKey('Materi', $response->json('grouped'));
        $this->assertArrayHasKey('Study Planner', $response->json('grouped'));
    }

    public function test_pencarian_mengisolasi_user_dan_mengabaikan_data_terhapus_atau_diarsipkan(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Note::factory()->create([
            'user_id' => $userA->id,
            'title' => 'Rahasia Milik A',
            'is_archived' => false,
        ]);

        Note::factory()->create([
            'user_id' => $userB->id,
            'title' => 'Catatan Arsip B',
            'is_archived' => true,
        ]);

        $deletedNote = Note::factory()->create([
            'user_id' => $userB->id,
            'title' => 'Catatan Dihapus B',
            'is_archived' => false,
        ]);
        $deletedNote->delete();

        StudyPlan::factory()->create([
            'user_id' => $userA->id,
            'title' => 'Rahasia Study Plan A',
            'target_notes' => 'Target rahasia',
        ]);

        $this->actingAs($userB)->getJson('/search/quick?q=Rahasia')
            ->assertStatus(200)
            ->assertJsonPath('count', 0);

        $this->actingAs($userB)->getJson('/search/quick?q=Catatan')
            ->assertStatus(200)
            ->assertJsonPath('count', 0);
    }

    public function test_query_kosong_dan_batas_hasil_per_modul_diterapkan(): void
    {
        $user = User::factory()->create();

        Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'MK Disematkan',
            'is_pinned' => true,
            'is_archived' => false,
        ]);

        Note::factory()->count(8)->create([
            'user_id' => $user->id,
            'title' => 'Materi Banyak',
            'is_archived' => false,
        ]);

        $this->actingAs($user)->getJson('/search/quick?q=')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'MK Disematkan']);

        $this->actingAs($user)->getJson('/search/quick?q=Materi+Banyak&limit=3')
            ->assertStatus(200)
            ->assertJsonPath('count', 3);
    }
}
