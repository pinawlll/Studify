<?php

namespace App\Services;

use App\Enums\ScheduleCategory;
use App\Enums\StudyPlanStatus;
use App\Enums\TaskStatus;
use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalendarService
{
    /**
     * @return array<int, string>
     */
    public function getDayShortNames(): array
    {
        return [
            1 => 'Sen',
            2 => 'Sel',
            3 => 'Rab',
            4 => 'Kam',
            5 => 'Jum',
            6 => 'Sab',
            7 => 'Min',
        ];
    }

    /**
     * @return array<string, array{label: string, pillClass: string, dotClass: string}>
     */
    public function getCategoryStyles(): array
    {
        return [
            ScheduleCategory::Kuliah->value => [
                'label' => 'Kuliah',
                'pillClass' => 'border-[#25344F]/25 bg-[#25344F]/10 text-[#25344F] dark:border-[#617891]/50 dark:bg-[#617891]/25 dark:text-[#F0EEF3]',
                'dotClass' => 'bg-[#25344F] dark:bg-[#617891]',
            ],
            ScheduleCategory::Ujian->value => [
                'label' => 'Ujian & Presentasi',
                'pillClass' => 'border-[#632024]/30 bg-[#632024]/10 text-[#632024] dark:border-[#e28b8f]/40 dark:bg-[#632024]/45 dark:text-[#f2b8bc]',
                'dotClass' => 'bg-[#632024] dark:bg-[#e28b8f]',
            ],
            ScheduleCategory::Proyek->value => [
                'label' => 'Proyek',
                'pillClass' => 'border-[#D5B893] bg-[#D5B893]/35 text-[#6F4D38] dark:border-[#D5B893]/45 dark:bg-[#D5B893]/20 dark:text-[#D5B893]',
                'dotClass' => 'bg-[#D5B893]',
            ],
            ScheduleCategory::KegiatanKemahasiswaan->value => [
                'label' => 'Kegiatan Mahasiswa',
                'pillClass' => 'border-[#617891]/35 bg-[#617891]/15 text-[#25344F] dark:border-[#617891]/45 dark:bg-[#324052] dark:text-[#C7CED8]',
                'dotClass' => 'bg-[#617891]',
            ],
            'deadline_tugas' => [
                'label' => 'Deadline Tugas',
                'pillClass' => 'border-[#6F4D38]/35 bg-[#6F4D38]/12 text-[#6F4D38] dark:border-[#D5B893]/40 dark:bg-[#6F4D38]/35 dark:text-[#D5B893]',
                'dotClass' => 'bg-[#6F4D38] dark:bg-[#D5B893]',
            ],
            'sesi_belajar' => [
                'label' => 'Sesi Belajar',
                'pillClass' => 'border-emerald-700/25 bg-emerald-50 text-[#2f5e4e] dark:border-emerald-700/45 dark:bg-emerald-950/45 dark:text-[#8ec5ad]',
                'dotClass' => 'bg-[#2f5e4e] dark:bg-[#8ec5ad]',
            ],
        ];
    }

    /**
     * Bangun data Academic Calendar (month | week | agenda) untuk user aktif.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getCalendarData(User $user, string $viewMode, Carbon $referenceDate, array $filters = []): array
    {
        $category = (string) ($filters['category'] ?? '');
        $showTasks = (bool) ($filters['show_tasks'] ?? true);

        if ($viewMode === 'month') {
            $monthStart = $referenceDate->copy()->startOfMonth();
            $monthEnd = $referenceDate->copy()->endOfMonth();
            $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
            $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

            $eventsByDate = $this->collectEventsInRange($user, $gridStart, $gridEnd, $category, $showTasks);
            $days = $this->buildDayCells($gridStart, $gridEnd, $eventsByDate, $monthStart->month);

            return [
                'periodLabel' => $monthStart->copy()->locale('id')->translatedFormat('F Y'),
                'prevDate' => $monthStart->copy()->subMonth()->toDateString(),
                'nextDate' => $monthStart->copy()->addMonth()->toDateString(),
                'days' => $days,
                'agendaItems' => collect(),
            ];
        }

        if ($viewMode === 'week') {
            $weekStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
            $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

            $eventsByDate = $this->collectEventsInRange($user, $weekStart, $weekEnd, $category, $showTasks);
            $days = $this->buildDayCells($weekStart, $weekEnd, $eventsByDate, $referenceDate->month);

            return [
                'periodLabel' => $weekStart->copy()->locale('id')->translatedFormat('d M') . ' – ' . $weekEnd->copy()->locale('id')->translatedFormat('d M Y'),
                'prevDate' => $weekStart->copy()->subWeek()->toDateString(),
                'nextDate' => $weekStart->copy()->addWeek()->toDateString(),
                'days' => $days,
                'agendaItems' => collect(),
            ];
        }

        // Agenda mode: 30 hari dari referenceDate
        $rangeStart = $referenceDate->copy()->startOfDay();
        $rangeEnd = $referenceDate->copy()->addDays(29)->endOfDay();
        $eventsByDate = $this->collectEventsInRange($user, $rangeStart, $rangeEnd, $category, $showTasks);

        $agendaItems = collect($eventsByDate)
            ->map(function (Collection $items, string $dateStr) {
                $d = Carbon::parse($dateStr);

                return [
                    'date' => $d,
                    'date_label' => $d->copy()->locale('id')->translatedFormat('l, d F Y'),
                    'is_today' => $d->isToday(),
                    'items' => $items,
                ];
            })
            ->sortKeys()
            ->values();

        return [
            'periodLabel' => $rangeStart->copy()->locale('id')->translatedFormat('d M') . ' – ' . $rangeEnd->copy()->locale('id')->translatedFormat('d M Y'),
            'prevDate' => $rangeStart->copy()->subDays(30)->toDateString(),
            'nextDate' => $rangeStart->copy()->addDays(30)->toDateString(),
            'days' => collect(),
            'agendaItems' => $agendaItems,
        ];
    }

    /**
     * Kumpulkan jadwal aktif & deadline tugas belum selesai dalam rentang tanggal, dikelompokkan per Y-m-d.
     *
     * @return array<string, Collection>
     */
    private function collectEventsInRange(
        User $user,
        Carbon $start,
        Carbon $end,
        string $category,
        bool $showTasks
    ): array {
        $styles = $this->getCategoryStyles();
        $grouped = [];

        $includeSchedules = $category === '' || ! in_array($category, ['deadline_tugas', 'sesi_belajar'], true);
        if ($includeSchedules) {
            $schedules = Schedule::ownedBy($user)
                ->with('course:id,name,code,icon_emoji')
                ->where('is_active', true)
                ->when($category !== '', fn ($q) => $q->where('category', $category))
                ->where(function ($query) use ($start, $end) {
                    $query->where('schedule_type', 'recurring')
                        ->orWhere(function ($q) use ($start, $end) {
                            $q->where('schedule_type', 'one_time')
                                ->whereBetween('event_date', [$start->toDateString(), $end->toDateString()]);
                        });
                })
                ->orderBy('start_time')
                ->get();

            $cursor = $start->copy()->startOfDay();
            $endDay = $end->copy()->startOfDay();

            while ($cursor->lte($endDay)) {
                $dateKey = $cursor->toDateString();
                $dayOfWeek = $cursor->dayOfWeekIso;

                foreach ($schedules as $schedule) {
                    $matches = $schedule->schedule_type === 'recurring'
                        ? (int) $schedule->day_of_week === $dayOfWeek
                        : ($schedule->event_date && $schedule->event_date->isSameDay($cursor));

                    if (! $matches) {
                        continue;
                    }

                    $catKey = $schedule->category->value;
                    $style = $styles[$catKey] ?? $styles[ScheduleCategory::Kuliah->value];
                    $timeStr = Carbon::parse($schedule->start_time)->format('H:i') . ' – ' . Carbon::parse($schedule->end_time)->format('H:i');

                    $grouped[$dateKey][] = [
                        'id' => 'schedule-' . $schedule->id . '-' . $dateKey,
                        'source' => 'schedule',
                        'title' => $schedule->title,
                        'category' => $catKey,
                        'category_label' => $style['label'],
                        'pill_class' => $style['pillClass'],
                        'dot_class' => $style['dotClass'],
                        'date_label' => $cursor->copy()->locale('id')->translatedFormat('l, d F Y'),
                        'time_label' => $timeStr,
                        'sort_time' => Carbon::parse($schedule->start_time)->format('H:i:s'),
                        'location' => $schedule->location,
                        'course_name' => $schedule->course?->name,
                        'description' => $schedule->notes_short,
                        'url' => route('schedules.show', $schedule),
                    ];
                }

                $cursor->addDay();
            }
        }

        $includeTasks = $showTasks && ($category === '' || $category === 'deadline_tugas');
        if ($includeTasks) {
            $tasks = Task::ownedBy($user)
                ->with('course:id,name,code,icon_emoji')
                ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value])
                ->whereNotNull('due_at')
                ->whereBetween('due_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
                ->orderBy('due_at')
                ->get();

            $taskStyle = $styles['deadline_tugas'];

            foreach ($tasks as $task) {
                $dateKey = $task->due_at->toDateString();
                $grouped[$dateKey][] = [
                    'id' => 'task-' . $task->id,
                    'source' => 'task',
                    'title' => 'Deadline: ' . $task->title,
                    'category' => 'deadline_tugas',
                    'category_label' => $taskStyle['label'],
                    'pill_class' => $taskStyle['pillClass'],
                    'dot_class' => $taskStyle['dotClass'],
                    'date_label' => $task->due_at->copy()->locale('id')->translatedFormat('l, d F Y'),
                    'time_label' => 'Tenggat ' . $task->due_at->format('H:i'),
                    'sort_time' => $task->due_at->format('H:i:s'),
                    'location' => null,
                    'course_name' => $task->course?->name,
                    'description' => $task->description,
                    'url' => route('tasks.show', $task),
                ];
            }
        }

        $includeStudyPlans = $category === '' || $category === 'sesi_belajar';
        if ($includeStudyPlans) {
            $studyPlans = StudyPlan::ownedBy($user)
                ->with('course:id,name,code,icon_emoji')
                ->whereBetween('study_date', [$start->toDateString(), $end->toDateString()])
                ->where('status', '!=', StudyPlanStatus::Completed->value)
                ->orderBy('start_time')
                ->get();

            $planStyle = $styles['sesi_belajar'];

            foreach ($studyPlans as $plan) {
                $dateKey = $plan->study_date->toDateString();
                $startTime = Carbon::parse($plan->start_time);
                $endTime = $startTime->copy()->addMinutes($plan->duration_minutes);

                $grouped[$dateKey][] = [
                    'id' => 'study-plan-' . $plan->id,
                    'source' => 'study_plan',
                    'title' => 'Belajar: ' . $plan->title,
                    'category' => 'sesi_belajar',
                    'category_label' => $planStyle['label'],
                    'pill_class' => $planStyle['pillClass'],
                    'dot_class' => $planStyle['dotClass'],
                    'date_label' => $plan->study_date->copy()->locale('id')->translatedFormat('l, d F Y'),
                    'time_label' => $startTime->format('H:i') . ' – ' . $endTime->format('H:i') . " ({$plan->duration_minutes} mnt)",
                    'sort_time' => $startTime->format('H:i:s'),
                    'location' => null,
                    'course_name' => $plan->course?->name,
                    'description' => $plan->target_notes,
                    'url' => route('study-planner.show', $plan),
                ];
            }
        }

        foreach ($grouped as $dateKey => $items) {
            $grouped[$dateKey] = collect($items)->sortBy('sort_time')->values();
        }

        return $grouped;
    }

    /**
     * @param  array<string, Collection>  $eventsByDate
     */
    private function buildDayCells(Carbon $start, Carbon $end, array $eventsByDate, int $activeMonth): Collection
    {
        $days = collect();
        $cursor = $start->copy()->startOfDay();
        $endDay = $end->copy()->startOfDay();
        $dayNames = $this->getDayShortNames();

        while ($cursor->lte($endDay)) {
            $dateKey = $cursor->toDateString();
            $days->push([
                'date' => $cursor->copy(),
                'date_key' => $dateKey,
                'day_short' => $dayNames[$cursor->dayOfWeekIso] ?? '',
                'day_number' => $cursor->day,
                'is_today' => $cursor->isToday(),
                'is_current_month' => $cursor->month === $activeMonth,
                'items' => $eventsByDate[$dateKey] ?? collect(),
            ]);

            $cursor->addDay();
        }

        return $days;
    }
}
