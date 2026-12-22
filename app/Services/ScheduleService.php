<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ScheduleService
{
    /**
     * Nama hari dalam Bahasa Indonesia (1 = Senin .. 7 = Minggu).
     *
     * @return array<int, string>
     */
    public function getDayNames(): array
    {
        return [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
    }

    /**
     * Bangun data kalender mingguan (Senin–Minggu) untuk pengguna.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getWeekCalendarData(User $user, Carbon $referenceDate, array $filters = []): array
    {
        $weekStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

        $category = $filters['category'] ?? '';
        $courseId = $filters['course_id'] ?? '';
        $showInactive = (bool) ($filters['show_inactive'] ?? false);

        $schedules = Schedule::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->when(! $showInactive, fn ($q) => $q->where('is_active', true))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->where(function ($query) use ($weekStart, $weekEnd) {
                $query->where('schedule_type', 'recurring')
                    ->orWhere(function ($q) use ($weekStart, $weekEnd) {
                        $q->where('schedule_type', 'one_time')
                            ->whereBetween('event_date', [$weekStart->toDateString(), $weekEnd->toDateString()]);
                    });
            })
            ->orderBy('start_time')
            ->get();

        $dayNames = $this->getDayNames();
        $days = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $dayOfWeek = $date->dayOfWeekIso;

            $items = $schedules->filter(function (Schedule $item) use ($date, $dayOfWeek) {
                if ($item->schedule_type === 'recurring') {
                    return (int) $item->day_of_week === $dayOfWeek;
                }

                return $item->event_date && $item->event_date->isSameDay($date);
            })->sortBy('start_time')->values();

            $days->push([
                'date' => $date,
                'day_name' => $dayNames[$dayOfWeek] ?? $date->locale('id')->translatedFormat('l'),
                'is_today' => $date->isToday(),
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
     * Daftar agenda jadwal untuk tampilan list.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listAgendaForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $category = $filters['category'] ?? '';
        $courseId = $filters['course_id'] ?? '';
        $showInactive = (bool) ($filters['show_inactive'] ?? false);

        return Schedule::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->when(! $showInactive, fn ($q) => $q->where('is_active', true))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->orderByDesc('is_active')
            ->orderBy('schedule_type')
            ->orderBy('day_of_week')
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Ringkasan statistik jadwal milik pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = Schedule::ownedBy($user);

        return [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('is_active', true)->count(),
            'recurring' => (clone $base)->where('schedule_type', 'recurring')->count(),
            'one_time' => (clone $base)->where('schedule_type', 'one_time')->count(),
        ];
    }

    public function getUserCourses(User $user): Collection
    {
        return Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'icon_emoji']);
    }

    /**
     * Simpan jadwal baru.
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data): Schedule
    {
        return Schedule::create([
            'user_id' => $user->id,
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'category' => $data['category'],
            'schedule_type' => $data['schedule_type'],
            'day_of_week' => $data['schedule_type'] === 'recurring' ? (int) $data['day_of_week'] : null,
            'event_date' => $data['schedule_type'] === 'one_time' ? $data['event_date'] : null,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'notes_short' => $data['notes_short'] ?? null,
            'color_tag' => ($data['color_tag'] ?? null) ?: 'teal',
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ]);
    }

    /**
     * Perbarui jadwal.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSchedule(Schedule $schedule, array $data): Schedule
    {
        $schedule->update([
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'category' => $data['category'],
            'schedule_type' => $data['schedule_type'],
            'day_of_week' => $data['schedule_type'] === 'recurring' ? (int) $data['day_of_week'] : null,
            'event_date' => $data['schedule_type'] === 'one_time' ? $data['event_date'] : null,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'] ?? null,
            'notes_short' => $data['notes_short'] ?? null,
            'color_tag' => ($data['color_tag'] ?? null) ?: 'teal',
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $schedule->is_active,
        ]);

        return $schedule->refresh();
    }

    public function toggleActive(Schedule $schedule): Schedule
    {
        $schedule->update(['is_active' => ! $schedule->is_active]);

        return $schedule->refresh();
    }

    public function deleteSchedule(Schedule $schedule): void
    {
        $schedule->delete();
    }
}
