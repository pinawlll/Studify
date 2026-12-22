<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_academic_calendar(): void
    {
        $this->get('/calendar')->assertRedirect('/login');
    }

    public function test_kalender_bulanan_menampilkan_jadwal_rutin_ujian_dan_deadline_tugas_belum_selesai(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'Basis Data']);
        $today = Carbon::today();

        // Jadwal rutin hari ini
        Schedule::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Kuliah Basis Data',
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => $today->dayOfWeekIso,
            'start_time' => '08:00:00',
            'end_time' => '09:40:00',
            'is_active' => true,
        ]);

        // Jadwal ujian bulan ini
        Schedule::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'UTS Basis Data',
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'event_date' => $today->copy()->startOfMonth()->addDays(10)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:30:00',
            'is_active' => true,
        ]);

        // Tugas belum selesai -> harus muncul
        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'ERD Sistem Kampus',
            'status' => 'todo',
            'due_at' => $today->copy()->startOfMonth()->addDays(12)->setTime(23, 59),
        ]);

        // Tugas sudah selesai -> tidak boleh muncul
        Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'title' => 'Tugas Sudah Beres',
            'status' => 'done',
            'due_at' => $today->copy()->startOfMonth()->addDays(12)->setTime(12, 0),
            'completed_at' => now(),
        ]);

        $this->actingAs($user)->get('/calendar?view=month&date=' . $today->toDateString())
            ->assertStatus(200)
            ->assertSee('Kuliah Basis Data')
            ->assertSee('UTS Basis Data')
            ->assertSee('Deadline: ERD Sistem Kampus')
            ->assertDontSee('Tugas Sudah Beres');
    }

    public function test_toggle_sembunyikan_deadline_dan_filter_kategori_berfungsi(): void
    {
        $user = User::factory()->create();
        $today = Carbon::today();

        Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Rapat Proyek Akhir',
            'category' => 'proyek',
            'schedule_type' => 'one_time',
            'event_date' => $today->toDateString(),
            'start_time' => '13:00:00',
            'end_time' => '14:00:00',
            'is_active' => true,
        ]);

        Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Submit Proposal',
            'status' => 'in_progress',
            'due_at' => $today->copy()->setTime(18, 0),
        ]);

        // Toggle show_tasks=0 menyembunyikan deadline tugas
        $this->actingAs($user)->get('/calendar?view=week&show_tasks=0')
            ->assertStatus(200)
            ->assertSee('Rapat Proyek Akhir')
            ->assertDontSee('Deadline: Submit Proposal');

        // Filter category=deadline_tugas hanya menampilkan deadline tugas
        $this->actingAs($user)->get('/calendar?view=agenda&category=deadline_tugas')
            ->assertStatus(200)
            ->assertSee('Deadline: Submit Proposal')
            ->assertDontSee('Rapat Proyek Akhir');
    }

    public function test_kalender_mengisolasi_data_antar_pengguna(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $today = Carbon::today();

        Schedule::factory()->create([
            'user_id' => $other->id,
            'title' => 'Jadwal Rahasia Orang Lain',
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'event_date' => $today->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'is_active' => true,
        ]);

        Task::factory()->create([
            'user_id' => $other->id,
            'title' => 'Tugas Rahasia Orang Lain',
            'status' => 'todo',
            'due_at' => $today->copy()->setTime(20, 0),
        ]);

        $this->actingAs($owner)->get('/calendar?view=month')
            ->assertStatus(200)
            ->assertDontSee('Jadwal Rahasia Orang Lain')
            ->assertDontSee('Tugas Rahasia Orang Lain');
    }
}
