<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Task;
use App\Models\TaskChecklist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_halaman_tugas(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
        $this->get('/tasks/create')->assertRedirect('/login');
    }

    public function test_daftar_tugas_list_dan_kanban_berfungsi(): void
    {
        $user = User::factory()->create();
        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Tugas Terlambat',
            'status' => 'todo',
            'priority' => 'high',
            'due_at' => now()->subDay(),
        ]);

        $this->actingAs($user)->get('/tasks')
            ->assertStatus(200)
            ->assertSee('Tugas Terlambat')
            ->assertSee('Terlambat');

        $this->actingAs($user)->get('/tasks?view=kanban')
            ->assertStatus(200)
            ->assertSee('Tugas Terlambat')
            ->assertSee('Belum Dikerjakan');
    }

    public function test_membuat_mengedit_dan_menghapus_tugas_beserta_checklist(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'RPL']);

        $createRes = $this->actingAs($user)->post('/tasks', [
            'title' => 'Proyek Akhir',
            'description' => 'Buat aplikasi web',
            'course_id' => $course->id,
            'task_type' => 'kelompok',
            'group_members' => 'Andi, Budi',
            'due_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'priority' => 'high',
            'status' => 'todo',
            'checklists' => ['Desain ERD', 'Implementasi API'],
        ]);

        $task = Task::where('user_id', $user->id)->first();
        $this->assertNotNull($task);
        $createRes->assertRedirect(route('tasks.show', $task));
        $this->assertCount(2, $task->checklists);

        // Update
        $this->actingAs($user)->put(route('tasks.update', $task), [
            'title' => 'Proyek Akhir Revisi',
            'course_id' => $course->id,
            'task_type' => 'individu',
            'priority' => 'medium',
            'status' => 'in_progress',
            'due_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('tasks.show', $task));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Proyek Akhir Revisi',
            'status' => 'in_progress',
            'priority' => 'medium',
        ]);

        // Soft delete
        $this->actingAs($user)->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_perubahan_status_tugas_mengisi_completed_at_dan_memperbarui_dashboard(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laporan Mingguan',
            'status' => 'todo',
            'due_at' => now()->addDay(),
        ]);

        $this->actingAs($user)->patch(route('tasks.status', $task), ['status' => 'done'])
            ->assertRedirect();

        $this->assertNotNull($task->fresh()->completed_at);

        $this->actingAs($user)->get('/dashboard')
            ->assertStatus(200)
            ->assertViewHas('stats', fn ($stats) => $stats['completed_tasks'] === 1 && $stats['pending_tasks'] === 0);
    }

    public function test_manajemen_checklist_tugas_berfungsi(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post(route('tasks.checklists.store', $task), [
            'title' => 'Langkah 1',
        ])->assertRedirect();

        $checklist = TaskChecklist::where('task_id', $task->id)->first();
        $this->assertNotNull($checklist);
        $this->assertFalse($checklist->is_done);

        $this->actingAs($user)->patch(route('tasks.checklists.toggle', [$task, $checklist]))
            ->assertRedirect();
        $this->assertTrue($checklist->fresh()->is_done);

        $this->actingAs($user)->put(route('tasks.checklists.update', [$task, $checklist]), [
            'title' => 'Langkah 1 Diedit',
        ])->assertRedirect();
        $this->assertEquals('Langkah 1 Diedit', $checklist->fresh()->title);

        $this->actingAs($user)->delete(route('tasks.checklists.destroy', [$task, $checklist]))
            ->assertRedirect();
        $this->assertDatabaseMissing('task_checklists', ['id' => $checklist->id]);
    }

    public function test_filter_dan_pencarian_tugas_serta_integrasi_course_workspace(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'Keamanan Informasi']);

        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Audit Sistem',
            'priority' => 'high',
            'status' => 'todo',
            'task_type' => 'kelompok',
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Tugas Umum Biasa',
            'priority' => 'low',
            'status' => 'done',
            'task_type' => 'individu',
        ]);

        $this->actingAs($user)->get('/tasks?search=Audit&course_id=' . $course->id . '&priority=high&task_type=kelompok&sort=priority_desc')
            ->assertStatus(200)
            ->assertSee('Audit Sistem')
            ->assertDontSee('Tugas Umum Biasa');

        $this->actingAs($user)->get(route('courses.show', $course))
            ->assertStatus(200)
            ->assertSee('Audit Sistem');
    }

    public function test_validasi_menolak_course_id_milik_pengguna_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner)->from('/tasks/create')->post('/tasks', [
            'title' => 'Tugas Ilegal',
            'course_id' => $otherCourse->id,
            'task_type' => 'individu',
            'priority' => 'medium',
            'status' => 'todo',
        ])->assertRedirect('/tasks/create')->assertSessionHasErrors('course_id');
    }

    public function test_pengguna_lain_ditolak_403_saat_mengakses_atau_mengubah_tugas(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);
        $checklist = TaskChecklist::factory()->create(['task_id' => $task->id, 'user_id' => $owner->id]);

        $this->actingAs($intruder)->get(route('tasks.show', $task))->assertForbidden();
        $this->actingAs($intruder)->get(route('tasks.edit', $task))->assertForbidden();
        $this->actingAs($intruder)->put(route('tasks.update', $task), [
            'title' => 'Hack',
            'task_type' => 'individu',
            'priority' => 'low',
            'status' => 'done',
        ])->assertForbidden();
        $this->actingAs($intruder)->patch(route('tasks.status', $task), ['status' => 'done'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('tasks.destroy', $task))->assertForbidden();
        $this->actingAs($intruder)->post(route('tasks.checklists.store', $task), ['title' => 'Hack'])->assertForbidden();
        $this->actingAs($intruder)->patch(route('tasks.checklists.toggle', [$task, $checklist]))->assertForbidden();
    }
}
