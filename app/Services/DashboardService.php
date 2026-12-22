<?php

namespace App\Services;

use App\Enums\StudyPlanStatus;
use App\Enums\TaskStatus;
use App\Models\Course;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(private readonly NotificationService $notificationService) {}

    /**
     * Kumpulkan seluruh data ringkasan akademik untuk pengguna yang sedang login.
     *
     * @return array<string, mixed>
     */
    public function getSummaryForUser(User $user, ?Carbon $now = null): array
    {
        $now = $now ?? Carbon::now();

        $stats = $this->getStats($user);
        $upcomingTasks = $this->getUpcomingTasks($user);
        $todaySchedules = $this->getTodaySchedules($user, $now);
        $courses = $this->getRecentCourses($user);
        $nextStudyPlan = $this->getNextStudyPlan($user, $now);
        $studyProgress = $this->getStudyProgress($user);
        $notifications = $this->notificationService->getNotificationsForUser($user, $now);

        $hasAnyData = ($stats['total_courses'] > 0)
            || ($stats['total_notes'] > 0)
            || ($stats['pending_tasks'] > 0)
            || ($stats['completed_tasks'] > 0)
            || $todaySchedules->isNotEmpty()
            || ($studyProgress['total'] > 0);

        return [
            'greeting' => $this->resolveGreeting($now),
            'todayFormatted' => $now->copy()->locale('id')->translatedFormat('l, d F Y'),
            'stats' => $stats,
            'upcomingTasks' => $upcomingTasks,
            'todaySchedules' => $todaySchedules,
            'courses' => $courses,
            'nextStudyPlan' => $nextStudyPlan,
            'studyProgress' => $studyProgress,
            'recentNotifications' => $notifications->take(4),
            'unreadNotificationsCount' => $notifications->where('is_read', false)->count(),
            'hasAnyData' => $hasAnyData,
        ];
    }

    /**
     * Hitung metrik statistik utama milik pengguna.
     *
     * @return array<string, int>
     */
    private function getStats(User $user): array
    {
        $totalCourses = Course::ownedBy($user)
            ->where('is_archived', false)
            ->count();

        $totalNotes = Note::ownedBy($user)
            ->where('is_archived', false)
            ->count();

        $pendingTasks = Task::ownedBy($user)
            ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value])
            ->count();

        $completedTasks = Task::ownedBy($user)
            ->where('status', TaskStatus::Done->value)
            ->count();

        return [
            'total_courses' => $totalCourses,
            'total_notes' => $totalNotes,
            'pending_tasks' => $pendingTasks,
            'completed_tasks' => $completedTasks,
        ];
    }

    /**
     * Ambil daftar tugas belum selesai dengan deadline terdekat.
     */
    private function getUpcomingTasks(User $user, int $limit = 5): Collection
    {
        return Task::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value])
            ->whereNotNull('due_at')
            ->orderBy('due_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Ambil jadwal aktif hari ini (baik rutin mingguan maupun tanggal tertentu).
     */
    private function getTodaySchedules(User $user, Carbon $now): Collection
    {
        $todayDate = $now->toDateString();
        $dayOfWeek = $now->dayOfWeekIso;

        return Schedule::ownedBy($user)
            ->with('course:id,name,code')
            ->where('is_active', true)
            ->where(function ($query) use ($todayDate, $dayOfWeek) {
                $query->where(function ($q) use ($todayDate) {
                    $q->where('schedule_type', 'one_time')
                        ->whereDate('event_date', $todayDate);
                })->orWhere(function ($q) use ($dayOfWeek) {
                    $q->where('schedule_type', 'recurring')
                        ->where('day_of_week', $dayOfWeek);
                });
            })
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Ambil daftar mata kuliah aktif milik pengguna (diprioritaskan yang disematkan).
     */
    private function getRecentCourses(User $user, int $limit = 4): Collection
    {
        return Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->limit($limit)
            ->get(['id', 'code', 'name', 'lecturer', 'credits', 'semester', 'icon_emoji', 'is_pinned']);
    }

    /**
     * Ambil sesi belajar terdekat yang belum selesai.
     */
    private function getNextStudyPlan(User $user, Carbon $now): ?StudyPlan
    {
        return StudyPlan::ownedBy($user)
            ->with('course:id,name,icon_emoji')
            ->where('status', '!=', StudyPlanStatus::Completed->value)
            ->whereDate('study_date', '>=', $now->toDateString())
            ->orderBy('study_date')
            ->orderBy('start_time')
            ->first();
    }

    /**
     * Ringkasan progres Study Planner.
     *
     * @return array<string, int>
     */
    private function getStudyProgress(User $user): array
    {
        $base = StudyPlan::ownedBy($user);
        $total = (clone $base)->count();
        $completed = (clone $base)->where('status', StudyPlanStatus::Completed->value)->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
        ];
    }

    /**
     * Tentukan sapaan waktu dalam Bahasa Indonesia.
     */
    private function resolveGreeting(Carbon $now): string
    {
        $hour = (int) $now->format('G');

        return match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat Pagi',
            $hour >= 11 && $hour < 15 => 'Selamat Siang',
            $hour >= 15 && $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };
    }
}
