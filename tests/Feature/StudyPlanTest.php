<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_study_planner(): void
    {
        $this->get('/study-planner')->assertRedirect('/login');
        $this->get('/study-planner/create')->assertRedirect('/login');
    }

    public function test_pengguna_dapat_membuat_melihat_mengedit_dan_menghapus_rencana_belajar(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id, 'name' => 'Algoritma']);

        // Create
        $res = $this->actingAs($user)->post('/study-planner', [
            'title' => 'Latihan Dynamic Programming',
            'course_id' => $course->id,
            'target_notes' => 'Selesaikan 5 soal knapsack',
            'study_date' => now()->toDateString(),
            'start_time' => '19:30',
            'duration_minutes' => 90,
            'status' => 'not_started',
        ]);

        $plan = StudyPlan::where('user_id', $user->id)->firstOrFail();
        $res->assertRedirect(route('study-planner.show', $plan));

        // Read
        $this->actingAs($user)->get(route('study-planner.show', $plan))
            ->assertStatus(200)
            ->assertSee('Latihan Dynamic Programming')
            ->assertSee('90 menit');

        // Update
        $this->actingAs($user)->put(route('study-planner.update', $plan), [
            'title' => 'Latihan DP Lanjut',
            'course_id' => $course->id,
            'target_notes' => 'Tambah 3 soal graf',
            'study_date' => now()->toDateString(),
            'start_time' => '20:00',
            'duration_minutes' => 120,
            'status' => 'in_progress',
        ])->assertRedirect(route('study-planner.show', $plan));

        $this->assertDatabaseHas('study_plans', [
            'id' => $plan->id,
            'title' => 'Latihan DP Lanjut',
            'status' => 'in_progress',
            'duration_minutes' => 120,
        ]);

        // Status -> completed & riwayat
        $this->actingAs($user)->patch(route('study-planner.status', $plan), [
            'status' => 'completed',
        ])->assertRedirect();

        $this->assertNotNull($plan->fresh()->completed_at);

        $this->actingAs($user)->get('/study-planner')
            ->assertStatus(200)
            ->assertSee('Riwayat Sesi Belajar Selesai')
            ->assertSee('100%');

        // Delete
        $this->actingAs($user)->delete(route('study-planner.destroy', $plan))
            ->assertRedirect(route('study-planner.index'));
        $this->assertDatabaseMissing('study_plans', ['id' => $plan->id]);
    }

    public function test_tampilan_mingguan_filter_dan_validasi_course_berfungsi(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $courseA = Course::factory()->create(['user_id' => $owner->id, 'name' => 'Jaringan']);
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        StudyPlan::factory()->create([
            'user_id' => $owner->id,
            'course_id' => $courseA->id,
            'title' => 'Belajar Subnetting',
            'study_date' => now()->toDateString(),
            'status' => 'not_started',
        ]);

        StudyPlan::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Belajar Umum Selesai',
            'study_date' => now()->addDay()->toDateString(),
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $this->actingAs($owner)->get('/study-planner?view=week')
            ->assertStatus(200)
            ->assertSee('Belajar Subnetting');

        $this->actingAs($owner)->get('/study-planner?course_id=' . $courseA->id . '&status=not_started')
            ->assertStatus(200)
            ->assertSee('Belajar Subnetting')
            ->assertViewHas('plans', fn ($plans) => $plans->total() === 1 && $plans->first()->title === 'Belajar Subnetting');

        // Tolak course milik orang lain
        $this->actingAs($owner)->from('/study-planner/create')->post('/study-planner', [
            'title' => 'Rencana Ilegal',
            'course_id' => $otherCourse->id,
            'study_date' => now()->toDateString(),
            'start_time' => '19:00',
            'duration_minutes' => 60,
            'status' => 'not_started',
        ])->assertRedirect('/study-planner/create')->assertSessionHasErrors('course_id');
    }

    public function test_integrasi_study_planner_ke_academic_calendar_dan_proteksi_idor(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $plan = StudyPlan::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Sesi Persiapan UTS',
            'study_date' => now()->toDateString(),
            'status' => 'in_progress',
        ]);

        // Muncul di Academic Calendar pemilik
        $this->actingAs($owner)->get('/calendar?view=month')
            ->assertStatus(200)
            ->assertSee('Belajar: Sesi Persiapan UTS');

        // Proteksi IDOR
        $this->actingAs($intruder)->get(route('study-planner.show', $plan))->assertForbidden();
        $this->actingAs($intruder)->get(route('study-planner.edit', $plan))->assertForbidden();
        $this->actingAs($intruder)->put(route('study-planner.update', $plan), [
            'title' => 'Hack',
            'study_date' => now()->toDateString(),
            'start_time' => '19:00',
            'duration_minutes' => 60,
            'status' => 'completed',
        ])->assertForbidden();
        $this->actingAs($intruder)->patch(route('study-planner.status', $plan), ['status' => 'completed'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('study-planner.destroy', $plan))->assertForbidden();
    }
}
