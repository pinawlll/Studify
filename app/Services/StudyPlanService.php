<?php

namespace App\Services;

use App\Enums\StudyPlanStatus;
use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StudyPlanService
{
    /**
     * Daftar rencana belajar terpaginasi dengan filter tanggal, mata kuliah, dan status.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $date = trim((string) ($filters['date'] ?? ''));
        $courseId = $filters['course_id'] ?? '';
        $status = $filters['status'] ?? '';

        return StudyPlan::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->when($date !== '', fn ($q) => $q->whereDate('study_date', $date))
            ->when($courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('study_date')
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * Data rencana belajar mingguan (Senin–Minggu) untuk tampilan mingguan.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getWeeklyData(User $user, Carbon $referenceDate, array $filters = []): array
    {
        $weekStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

        $courseId = $filters['course_id'] ?? '';
        $status = $filters['status'] ?? '';

        $plans = StudyPlan::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->whereBetween('study_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->when($courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('start_time')
            ->get();

        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $days = collect();

        for ($i = 0; $i < 7; $i++) {
            $d = $weekStart->copy()->addDays($i);
            $items = $plans->filter(fn (StudyPlan $p) => $p->study_date && $p->study_date->isSameDay($d))->values();

            $days->push([
                'date' => $d,
                'day_name' => $dayNames[$d->dayOfWeekIso] ?? '',
                'is_today' => $d->isToday(),
                'items' => $items,
            ]);
        }

        return [
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'prevWeek' => $weekStart->copy()->subWeek()->toDateString(),
            'nextWeek' => $weekStart->copy()->addWeek()->toDateString(),
            'days' => $days,
        ];
    }

    /**
     * Ringkasan progres & statistik belajar milik pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = StudyPlan::ownedBy($user);
        $total = (clone $base)->count();
        $completed = (clone $base)->where('status', StudyPlanStatus::Completed->value)->count();
        $inProgress = (clone $base)->where('status', StudyPlanStatus::InProgress->value)->count();
        $notStarted = (clone $base)->where('status', StudyPlanStatus::NotStarted->value)->count();
        $totalCompletedMinutes = (int) (clone $base)->where('status', StudyPlanStatus::Completed->value)->sum('duration_minutes');

        return [
            'total' => $total,
            'not_started' => $notStarted,
            'in_progress' => $inProgress,
            'completed' => $completed,
            'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            'completed_minutes' => $totalCompletedMinutes,
        ];
    }

    /**
     * Riwayat aktivitas belajar yang sudah selesai (terbaru lebih dulu).
     */
    public function getRecentCompletedHistory(User $user, int $limit = 6): Collection
    {
        return StudyPlan::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->where('status', StudyPlanStatus::Completed->value)
            ->orderByDesc('completed_at')
            ->latest('updated_at')
            ->limit($limit)
            ->get();
    }

    public function getUserCourses(User $user): Collection
    {
        return Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'icon_emoji']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data): StudyPlan
    {
        $status = StudyPlanStatus::from($data['status']);

        return StudyPlan::create([
            'user_id' => $user->id,
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'target_notes' => $data['target_notes'] ?? null,
            'study_date' => $data['study_date'],
            'start_time' => $data['start_time'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'status' => $status->value,
            'completed_at' => $status === StudyPlanStatus::Completed ? now() : null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePlan(StudyPlan $studyPlan, array $data): StudyPlan
    {
        $status = StudyPlanStatus::from($data['status']);

        $studyPlan->update([
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'target_notes' => $data['target_notes'] ?? null,
            'study_date' => $data['study_date'],
            'start_time' => $data['start_time'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'status' => $status->value,
            'completed_at' => $status === StudyPlanStatus::Completed ? ($studyPlan->completed_at ?? now()) : null,
        ]);

        return $studyPlan->refresh();
    }

    public function transitionStatus(StudyPlan $studyPlan, StudyPlanStatus $status): StudyPlan
    {
        $studyPlan->update([
            'status' => $status->value,
            'completed_at' => $status === StudyPlanStatus::Completed ? ($studyPlan->completed_at ?? now()) : null,
        ]);

        return $studyPlan->refresh();
    }

    public function deletePlan(StudyPlan $studyPlan): void
    {
        $studyPlan->delete();
    }
}
