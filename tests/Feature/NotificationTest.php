<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_notification_center(): void
    {
        $this->get('/notifications')->assertRedirect('/login');
        $this->post('/notifications/read')->assertRedirect('/login');
        $this->post('/notifications/read-all')->assertRedirect('/login');
    }

    public function test_notifikasi_dihasilkan_dari_tugas_jadwal_dan_study_planner_pengguna(): void
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laporan Audit SI',
            'status' => 'todo',
            'due_at' => now()->addDay(),
        ]);

        $schedule = Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'UTS Tata Kelola',
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'is_active' => true,
        ]);

        $plan = StudyPlan::factory()->create([
            'user_id' => $user->id,
            'title' => 'Review Materi UTS',
            'study_date' => now()->toDateString(),
            'start_time' => '19:00:00',
            'duration_minutes' => 60,
            'status' => 'not_started',
        ]);

        $this->actingAs($user)->get('/notifications')
            ->assertStatus(200)
            ->assertSee('Laporan Audit SI')
            ->assertSee('UTS Tata Kelola')
            ->assertSee('Review Materi UTS')
            ->assertSee('Belum Dibaca (3)');

        // Integrasi Dashboard & Topbar
        $this->actingAs($user)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Notifikasi Terbaru')
            ->assertSee('Review Materi UTS')
            ->assertSee('Laporan Audit SI');

        // Hapus task tidak menyebabkan error di Notification Center
        $task->delete();
        $this->actingAs($user)->get('/notifications')
            ->assertStatus(200)
            ->assertDontSee('Laporan Audit SI')
            ->assertSee('UTS Tata Kelola');
    }

    public function test_tandai_satu_dan_semua_notifikasi_dibaca_serta_redirect_ke_halaman_terkait(): void
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Tugas Kripto',
            'status' => 'in_progress',
            'due_at' => now()->subHours(2),
        ]);

        $plan = StudyPlan::factory()->create([
            'user_id' => $user->id,
            'title' => 'Belajar AES',
            'study_date' => now()->toDateString(),
            'status' => 'not_started',
        ]);

        // Klik notifikasi tugas -> tandai dibaca & redirect ke tasks.show
        $this->actingAs($user)->post(route('notifications.read'), [
            'notification_key' => "task:{$task->id}:overdue",
            'redirect_to' => route('tasks.show', $task),
        ])->assertRedirect(route('tasks.show', $task));

        $this->assertDatabaseHas('notification_reads', [
            'user_id' => $user->id,
            'notification_key' => "task:{$task->id}:overdue",
        ]);

        // Filter unread hanya menyisakan StudyPlan
        $this->actingAs($user)->get('/notifications?filter=unread')
            ->assertStatus(200)
            ->assertSee('Belajar AES')
            ->assertDontSee('Tugas Kripto');

        // Tandai semua dibaca
        $this->actingAs($user)->post(route('notifications.read-all'))->assertRedirect();

        $this->assertEquals(2, \App\Models\NotificationRead::where('user_id', $user->id)->count());

        $this->actingAs($user)->get('/notifications?filter=unread')
            ->assertStatus(200)
            ->assertSee('Semua Notifikasi Sudah Dibaca');
    }

    public function test_notifikasi_terisolasi_antar_pengguna(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        Task::factory()->create([
            'user_id' => $other->id,
            'title' => 'Tugas Rahasia Milik Lain',
            'status' => 'todo',
            'due_at' => now()->addDay(),
        ]);

        $this->actingAs($owner)->get('/notifications')
            ->assertStatus(200)
            ->assertDontSee('Tugas Rahasia Milik Lain')
            ->assertSee('Belum Ada Notifikasi');
    }
}
