<?php

namespace App\Http\Controllers;

use App\Enums\ScheduleCategory;
use App\Http\Requests\Schedule\StoreScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Models\Schedule;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(private readonly ScheduleService $scheduleService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);

        $user = $request->user();
        $viewMode = $request->query('view', 'week') === 'agenda' ? 'agenda' : 'week';

        $dateParam = $request->query('date');
        try {
            $referenceDate = $dateParam ? Carbon::parse($dateParam) : Carbon::today();
        } catch (\Throwable) {
            $referenceDate = Carbon::today();
        }

        $filters = [
            'category' => $request->query('category', ''),
            'course_id' => $request->query('course_id', ''),
            'show_inactive' => $request->boolean('show_inactive'),
        ];

        $weekData = $viewMode === 'week'
            ? $this->scheduleService->getWeekCalendarData($user, $referenceDate, $filters)
            : null;

        $agenda = $viewMode === 'agenda'
            ? $this->scheduleService->listAgendaForUser($user, $filters)
            : collect();

        return view('schedules.index', [
            'viewMode' => $viewMode,
            'weekData' => $weekData,
            'agenda' => $agenda,
            'stats' => $this->scheduleService->getStatsForUser($user),
            'courses' => $this->scheduleService->getUserCourses($user),
            'categories' => ScheduleCategory::cases(),
            'dayNames' => $this->scheduleService->getDayNames(),
            'filters' => $filters,
            'referenceDate' => $referenceDate,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Schedule::class);

        return view('schedules.create', [
            'courses' => $this->scheduleService->getUserCourses($request->user()),
            'categories' => ScheduleCategory::cases(),
            'dayNames' => $this->scheduleService->getDayNames(),
            'defaultCourseId' => $request->query('course_id'),
        ]);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $this->authorize('create', Schedule::class);

        $schedule = $this->scheduleService->createForUser($request->user(), $request->validated());

        return redirect()->route('schedules.show', $schedule)
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Schedule $schedule): View
    {
        $this->authorize('view', $schedule);

        $schedule->load('course:id,name,code,icon_emoji');

        return view('schedules.show', [
            'schedule' => $schedule,
            'dayNames' => $this->scheduleService->getDayNames(),
        ]);
    }

    public function edit(Request $request, Schedule $schedule): View
    {
        $this->authorize('update', $schedule);

        return view('schedules.edit', [
            'schedule' => $schedule,
            'courses' => $this->scheduleService->getUserCourses($request->user()),
            'categories' => ScheduleCategory::cases(),
            'dayNames' => $this->scheduleService->getDayNames(),
        ]);
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $this->scheduleService->updateSchedule($schedule, $request->validated());

        return redirect()->route('schedules.show', $schedule)
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function toggleActive(Schedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $updated = $this->scheduleService->toggleActive($schedule);

        return back()->with('success', $updated->is_active ? 'Jadwal diaktifkan.' : 'Jadwal dinonaktifkan.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);

        $this->scheduleService->deleteSchedule($schedule);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
