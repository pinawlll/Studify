<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IntegrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_lengkap_course_ke_note_task_schedule_material_dashboard_dan_search(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['name' => 'Mahasiswa Integrasi']);

        // 1. Buat Course
        $this->actingAs($user)->post('/courses', [
            'name' => 'Sistem Terdistribusi',
            'code' => 'SI-601',
            'credits' => 3,
            'semester' => 6,
        ])->assertRedirect();

        $course = Course::where('user_id', $user->id)->firstOrFail();

        // 2. Tambah Note terhubung Course
        $this->actingAs($user)->post('/notes', [
            'title' => 'Catatan Raft Consensus',
            'course_id' => $course->id,
            'content_markdown' => 'Leader election dan log replication',
        ])->assertRedirect();
        $note = Note::where('user_id', $user->id)->firstOrFail();

        // 3. Tambah Task terhubung Course
        $this->actingAs($user)->post('/tasks', [
            'title' => 'Implementasi Raft',
            'course_id' => $course->id,
            'task_type' => 'individu',
            'priority' => 'high',
            'status' => 'todo',
            'due_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect();
        $task = Task::where('user_id', $user->id)->firstOrFail();

        // 4. Tambah Schedule hari ini terhubung Course
        $this->actingAs($user)->post('/schedules', [
            'title' => 'Kuliah Sistem Terdistribusi',
            'course_id' => $course->id,
            'category' => 'kuliah',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:40',
            'is_active' => 1,
        ])->assertRedirect();

        // 5. Tambah Material terhubung Course
        $this->actingAs($user)->post('/materials', [
            'title' => 'Paper Raft PDF',
            'course_id' => $course->id,
            'type' => 'file',
            'material_category' => 'jurnal',
            'file' => UploadedFile::fake()->create('raft.pdf', 150, 'application/pdf'),
        ])->assertRedirect();

        // 6. Cek Course Workspace menampilkan seluruh 4 entitas
        $this->actingAs($user)->get(route('courses.show', $course))
            ->assertStatus(200)
            ->assertSee('Catatan Raft Consensus')
            ->assertSee('Implementasi Raft')
            ->assertSee('Kuliah Sistem Terdistribusi')
            ->assertSee('Paper Raft PDF');

        // 7. Selesaikan Task dan cek Dashboard berubah
        $this->actingAs($user)->patch(route('tasks.status', $task), ['status' => 'done'])
            ->assertRedirect();

        $this->actingAs($user)->get('/dashboard')
            ->assertStatus(200)
            ->assertViewHas('stats', [
                'total_courses' => 1,
                'total_notes' => 1,
                'pending_tasks' => 0,
                'completed_tasks' => 1,
            ])
            ->assertSee('Kuliah Sistem Terdistribusi');

        // 8. Quick Search menemukan Note & Material
        $this->actingAs($user)->getJson('/search/quick?q=Raft')
            ->assertStatus(200)
            ->assertJsonPath('count', 3)
            ->assertJsonFragment(['title' => 'Catatan Raft Consensus'])
            ->assertJsonFragment(['title' => 'Paper Raft PDF']);

        // 9. Hapus Note & cek Quick Search langsung diperbarui
        $this->actingAs($user)->delete(route('notes.destroy', $note))->assertRedirect();

        $this->actingAs($user)->getJson('/search/quick?q=Raft')
            ->assertStatus(200)
            ->assertJsonMissing(['title' => 'Catatan Raft Consensus']);

        // 10. Hapus Course dan pastikan Task/Material tetap ada dengan course_id null
        $this->actingAs($user)->delete(route('courses.destroy', $course))->assertRedirect();
        $this->assertNull($task->fresh()->course_id);
        $this->assertDatabaseHas('materials', ['user_id' => $user->id, 'course_id' => null]);
    }
}
