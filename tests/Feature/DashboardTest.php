<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_akses_dashboard_tanpa_login_redirect_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_dashboard_menampilkan_empty_state_untuk_pengguna_baru(): void
    {
        $user = User::factory()->create(['name' => 'Mahasiswa Baru']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200)
            ->assertSee('Mahasiswa Baru')
            ->assertSee('Ruang Kerja Akademik Anda Masih Kosong');
    }

    public function test_dashboard_menampilkan_statistik_tugas_terdekat_jadwal_hari_ini_dan_mata_kuliah(): void
    {
        $user = User::factory()->create(['name' => 'Mahasiswa Aktif']);

        $course = Course::factory()->create([
            'user_id' => $user->id,
            'name' => 'Rekayasa Perangkat Lunak',
            'code' => 'SI-401',
            'is_archived' => false,
        ]);

        Note::factory()->count(2)->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'is_archived' => false,
        ]);

        // 1 tugas terlambat (belum selesai)
        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Laporan Analisis Kebutuhan',
            'status' => 'todo',
            'due_at' => now()->subDay(),
        ]);

        // 1 tugas mendatang (belum selesai)
        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Diagram Use Case',
            'status' => 'in_progress',
            'due_at' => now()->addDays(2),
        ]);

        // 1 tugas selesai
        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Proposal Awal',
            'status' => 'done',
            'due_at' => now()->subDays(3),
            'completed_at' => now()->subDays(3),
        ]);

        // Jadwal hari ini (rutin & one-time)
        Schedule::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Kuliah RPL Pagi',
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => now()->dayOfWeekIso,
            'event_date' => null,
            'start_time' => '08:00:00',
            'end_time' => '09:40:00',
            'is_active' => true,
        ]);

        Schedule::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Kuis RPL Siang',
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'day_of_week' => null,
            'event_date' => now()->toDateString(),
            'start_time' => '13:00:00',
            'end_time' => '14:00:00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200)
            ->assertViewHas('stats', [
                'total_courses' => 1,
                'total_notes' => 2,
                'pending_tasks' => 2,
                'completed_tasks' => 1,
            ])
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Laporan Analisis Kebutuhan')
            ->assertSee('Terlambat')
            ->assertSee('Diagram Use Case')
            ->assertSee('Kuliah RPL Pagi')
            ->assertSee('Kuis RPL Siang')
            ->assertSeeInOrder(['Kuliah RPL Pagi', 'Kuis RPL Siang']);
    }

    public function test_dashboard_mengisolasi_data_antar_pengguna(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Data']);
        $other = User::factory()->create(['name' => 'Pengguna Lain']);

        $otherCourse = Course::factory()->create([
            'user_id' => $other->id,
            'name' => 'Mata Kuliah Rahasia',
        ]);

        Task::factory()->create([
            'user_id' => $other->id,
            'course_id' => $otherCourse->id,
            'title' => 'Tugas Rahasia Milik Orang Lain',
            'status' => 'todo',
            'due_at' => now()->addDay(),
        ]);

        Schedule::factory()->create([
            'user_id' => $other->id,
            'title' => 'Jadwal Rahasia Orang Lain',
            'category' => 'kuliah',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($owner)->get('/dashboard');

        $response->assertStatus(200)
            ->assertViewHas('stats', [
                'total_courses' => 0,
                'total_notes' => 0,
                'pending_tasks' => 0,
                'completed_tasks' => 0,
            ])
            ->assertDontSee('Mata Kuliah Rahasia')
            ->assertDontSee('Tugas Rahasia Milik Orang Lain')
            ->assertDontSee('Jadwal Rahasia Orang Lain')
            ->assertSee('Ruang Kerja Akademik Anda Masih Kosong');
    }
}
