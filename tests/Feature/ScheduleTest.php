<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_jadwal(): void
    {
        $this->get('/schedules')->assertRedirect('/login');
        $this->get('/schedules/create')->assertRedirect('/login');
    }

    public function test_pengguna_dapat_melihat_jadwal_miliknya_dan_navigasi_minggu(): void
    {
        $user = User::factory()->create();
        $today = Carbon::today();
        $nextWeekDate = $today->copy()->addWeek()->toDateString();

        Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Kuliah Minggu Ini',
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => $today->dayOfWeekIso,
            'event_date' => null,
            'start_time' => '08:00:00',
            'end_time' => '09:40:00',
            'is_active' => true,
        ]);

        Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Seminar Minggu Depan',
            'category' => 'kegiatan_kemahasiswaan',
            'schedule_type' => 'one_time',
            'day_of_week' => null,
            'event_date' => $nextWeekDate,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'is_active' => true,
        ]);

        $this->actingAs($user)->get('/schedules')
            ->assertStatus(200)
            ->assertSee('Kuliah Minggu Ini')
            ->assertDontSee('Seminar Minggu Depan');

        $this->actingAs($user)->get('/schedules?view=week&date=' . $nextWeekDate)
            ->assertStatus(200)
            ->assertSee('Kuliah Minggu Ini')
            ->assertSee('Seminar Minggu Depan');
    }

    public function test_pengguna_dapat_membuat_jadwal_berulang_dan_satu_kali(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id]);

        $resRecurring = $this->actingAs($user)->post('/schedules', [
            'title' => 'Kuliah Algoritma',
            'course_id' => $course->id,
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '09:40',
            'location' => 'Ruang 201',
            'is_active' => 1,
        ]);

        $recurring = Schedule::where('title', 'Kuliah Algoritma')->first();
        $this->assertNotNull($recurring);
        $resRecurring->assertRedirect(route('schedules.show', $recurring));

        $resOneTime = $this->actingAs($user)->post('/schedules', [
            'title' => 'UTS Algoritma',
            'course_id' => $course->id,
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'event_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:30',
            'location' => 'Aula',
            'is_active' => 1,
        ]);

        $oneTime = Schedule::where('title', 'UTS Algoritma')->first();
        $this->assertNotNull($oneTime);
        $resOneTime->assertRedirect(route('schedules.show', $oneTime));
    }

    public function test_validasi_menolak_jam_selesai_lebih_awal_dan_course_milik_orang_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner)->from('/schedules/create')->post('/schedules', [
            'title' => 'Jadwal Tidak Valid',
            'course_id' => $otherCourse->id,
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => 1,
            'start_time' => '10:00',
            'end_time' => '09:00',
        ])->assertRedirect('/schedules/create')->assertSessionHasErrors(['end_time', 'course_id']);
    }

    public function test_edit_toggle_aktif_dan_hapus_jadwal_berfungsi(): void
    {
        $user = User::factory()->create();
        $schedule = Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Rapat Proyek',
            'category' => 'proyek',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'is_active' => true,
        ]);

        $this->actingAs($user)->put(route('schedules.update', $schedule), [
            'title' => 'Rapat Proyek Revisi',
            'category' => 'proyek',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '15:00',
            'end_time' => '16:30',
            'is_active' => 1,
        ])->assertRedirect(route('schedules.show', $schedule));

        $this->assertDatabaseHas('schedules', ['id' => $schedule->id, 'title' => 'Rapat Proyek Revisi']);

        $this->actingAs($user)->patch(route('schedules.toggle-active', $schedule))->assertRedirect();
        $this->assertFalse($schedule->fresh()->is_active);

        $this->actingAs($user)->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('schedules.index'));
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_filter_kategori_dan_integrasi_dashboard_berfungsi(): void
    {
        $user = User::factory()->create();

        Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Jadwal Kuliah Hari Ini',
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => now()->dayOfWeekIso,
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
            'is_active' => true,
        ]);

        Schedule::factory()->create([
            'user_id' => $user->id,
            'title' => 'Jadwal Ujian Hari Ini',
            'category' => 'ujian',
            'schedule_type' => 'one_time',
            'event_date' => now()->toDateString(),
            'start_time' => '13:00:00',
            'end_time' => '14:30:00',
            'is_active' => true,
        ]);

        $this->actingAs($user)->get('/schedules?view=agenda&category=ujian')
            ->assertStatus(200)
            ->assertSee('Jadwal Ujian Hari Ini')
            ->assertDontSee('Jadwal Kuliah Hari Ini');

        $this->actingAs($user)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Jadwal Kuliah Hari Ini')
            ->assertSee('Jadwal Ujian Hari Ini');
    }

    public function test_proteksi_idor_menolak_pengguna_lain_dengan_403(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $schedule = Schedule::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)->get(route('schedules.show', $schedule))->assertForbidden();
        $this->actingAs($intruder)->get(route('schedules.edit', $schedule))->assertForbidden();
        $this->actingAs($intruder)->put(route('schedules.update', $schedule), [
            'title' => 'Hack',
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '09:00',
        ])->assertForbidden();
        $this->actingAs($intruder)->patch(route('schedules.toggle-active', $schedule))->assertForbidden();
        $this->actingAs($intruder)->delete(route('schedules.destroy', $schedule))->assertForbidden();
    }
}
