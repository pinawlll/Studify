<?php

namespace App\Services;

use App\Enums\ScheduleCategory;
use App\Enums\StudyPlanStatus;
use App\Enums\TaskStatus;
use App\Models\NotificationRead;
use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * Kumpulkan notifikasi dinamis nyata milik pengguna beserta status baca.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getNotificationsForUser(User $user, ?Carbon $now = null): Collection
    {
        $now = $now ?? Carbon::now();
        $today = $now->copy()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $threeDaysAhead = $now->copy()->addDays(3)->endOfDay();

        $readMap = NotificationRead::ownedBy($user)
            ->pluck('read_at', 'notification_key');

        $items = collect();

        // 1. Tugas terlambat & mendekati deadline (<= 3 hari)
        $tasks = Task::ownedBy($user)
            ->with('course:id,name')
            ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value])
            ->whereNotNull('due_at')
            ->where('due_at', '<=', $threeDaysAhead)
            ->orderBy('due_at')
            ->limit(25)
            ->get();

        foreach ($tasks as $task) {
            $isOverdue = $task->due_at->lt($now);
            $key = $isOverdue ? "task:{$task->id}:overdue" : "task:{$task->id}:due_soon";
            $coursePrefix = $task->course ? "{$task->course->name} · " : '';

            $items->push([
                'key' => $key,
                'category' => $isOverdue ? 'overdue' : 'deadline',
                'category_label' => $isOverdue ? 'Tugas Terlambat' : 'Deadline Mendekat',
                'badge_class' => $isOverdue
                    ? 'bg-[#f8eaeb] text-[#632024] border-[#632024]/25 dark:bg-[#632024]/40 dark:text-[#f2b8bc] dark:border-[#e28b8f]/35'
                    : 'bg-[#f5ede3] text-[#6F4D38] border-[#D5B893]/80 dark:bg-[#493729]/60 dark:text-[#D5B893] dark:border-[#D5B893]/40',
                'title' => $task->title,
                'description' => $coursePrefix . ($isOverdue
                    ? 'Melewati tenggat ' . $task->due_at->locale('id')->diffForHumans($now)
                    : 'Tenggat ' . $task->due_at->locale('id')->translatedFormat('d M Y, H:i')),
                'time_label' => $task->due_at->locale('id')->diffForHumans($now),
                'sort_at' => $task->due_at->timestamp,
                'priority_rank' => $isOverdue ? 1 : 2,
                'url' => route('tasks.show', $task),
                'is_read' => $readMap->has($key),
            ]);
        }

        // 2. Pengingat jadwal kuliah, ujian & kegiatan (hari ini & besok)
        $schedules = Schedule::ownedBy($user)
            ->with('course:id,name')
            ->where('is_active', true)
            ->where(function ($query) use ($today, $tomorrow) {
                $query->where('schedule_type', 'recurring')
                    ->orWhere(function ($q) use ($today, $tomorrow) {
                        $q->where('schedule_type', 'one_time')
                            ->whereBetween('event_date', [$today->toDateString(), $tomorrow->toDateString()]);
                    });
            })
            ->orderBy('start_time')
            ->get();

        foreach ([$today, $tomorrow] as $targetDate) {
            $dateStr = $targetDate->toDateString();
            $dayOfWeek = $targetDate->dayOfWeekIso;
            $dayLabel = $targetDate->isSameDay($today) ? 'Hari ini' : 'Besok';

            foreach ($schedules as $schedule) {
                $matches = $schedule->schedule_type === 'recurring'
                    ? (int) $schedule->day_of_week === $dayOfWeek
                    : ($schedule->event_date && $schedule->event_date->isSameDay($targetDate));

                if (! $matches) {
                    continue;
                }

                $key = "schedule:{$schedule->id}:{$dateStr}";
                $startAt = Carbon::parse($dateStr . ' ' . Carbon::parse($schedule->start_time)->format('H:i:s'));
                $isExam = $schedule->category === ScheduleCategory::Ujian;
                $loc = $schedule->location ? " · {$schedule->location}" : '';

                $items->push([
                    'key' => $key,
                    'category' => $isExam ? 'exam' : 'schedule',
                    'category_label' => $isExam ? 'Pengingat Ujian' : 'Jadwal ' . $schedule->category->label(),
                    'badge_class' => $isExam
                        ? 'bg-[#f8eaeb] text-[#632024] border-[#632024]/25 dark:bg-[#632024]/40 dark:text-[#f2b8bc] dark:border-[#e28b8f]/35'
                        : 'bg-[#eef2f6] text-[#25344F] border-[#617891]/30 dark:bg-[#324052] dark:text-[#F0EEF3] dark:border-[#617891]/40',
                    'title' => $schedule->title,
                    'description' => "{$dayLabel}, " . $startAt->format('H:i') . $loc,
                    'time_label' => $dayLabel . ', ' . $startAt->format('H:i'),
                    'sort_at' => $startAt->timestamp,
                    'priority_rank' => $isExam ? 2 : 3,
                    'url' => route('schedules.show', $schedule),
                    'is_read' => $readMap->has($key),
                ]);
            }
        }

        // 3. Pengingat sesi belajar Study Planner (hari ini & besok, belum selesai)
        $studyPlans = StudyPlan::ownedBy($user)
            ->with('course:id,name')
            ->whereBetween('study_date', [$today->toDateString(), $tomorrow->toDateString()])
            ->where('status', '!=', StudyPlanStatus::Completed->value)
            ->orderBy('study_date')
            ->orderBy('start_time')
            ->limit(15)
            ->get();

        foreach ($studyPlans as $plan) {
            $dateStr = $plan->study_date->toDateString();
            $key = "study_plan:{$plan->id}:{$dateStr}";
            $startAt = Carbon::parse($dateStr . ' ' . Carbon::parse($plan->start_time)->format('H:i:s'));
            $dayLabel = $plan->study_date->isSameDay($today) ? 'Hari ini' : 'Besok';
            $coursePrefix = $plan->course ? "{$plan->course->name} · " : '';

            $items->push([
                'key' => $key,
                'category' => 'study_plan',
                'category_label' => 'Sesi Belajar',
                'badge_class' => 'bg-emerald-50 text-[#2f5e4e] border-emerald-200/70 dark:bg-emerald-950/40 dark:text-[#8ec5ad] dark:border-emerald-800/50',
                'title' => $plan->title,
                'description' => "{$coursePrefix}{$dayLabel}, " . $startAt->format('H:i') . " ({$plan->duration_minutes} menit)",
                'time_label' => $dayLabel . ', ' . $startAt->format('H:i'),
                'sort_at' => $startAt->timestamp,
                'priority_rank' => 4,
                'url' => route('study-planner.show', $plan),
                'is_read' => $readMap->has($key),
            ]);
        }

        return $items->sort(function (array $a, array $b) {
            if ($a['is_read'] !== $b['is_read']) {
                return $a['is_read'] ? 1 : -1;
            }
            if ($a['priority_rank'] !== $b['priority_rank']) {
                return $a['priority_rank'] <=> $b['priority_rank'];
            }

            return $a['sort_at'] <=> $b['sort_at'];
        })->values();
    }

    public function markAsRead(User $user, string $key): void
    {
        NotificationRead::updateOrCreate(
            ['user_id' => $user->id, 'notification_key' => $key],
            ['read_at' => now()]
        );
    }

    public function markAllAsRead(User $user): int
    {
        $unread = $this->getNotificationsForUser($user)->where('is_read', false)->values();
        if ($unread->isEmpty()) {
            return 0;
        }

        $now = now();
        $rows = $unread->map(fn (array $item) => [
            'user_id' => $user->id,
            'notification_key' => $item['key'],
            'read_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        NotificationRead::upsert(
            $rows,
            ['user_id', 'notification_key'],
            ['read_at', 'updated_at']
        );

        return count($rows);
    }
}
