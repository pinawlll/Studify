<?php

namespace App\Http\Controllers;

use App\Services\CalendarService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function __construct(private readonly CalendarService $calendarService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $viewMode = $request->query('view', 'month');
        if (! in_array($viewMode, ['month', 'week', 'agenda'], true)) {
            $viewMode = 'month';
        }

        $dateParam = $request->query('date');
        try {
            $referenceDate = $dateParam ? Carbon::parse($dateParam) : Carbon::today();
        } catch (\Throwable) {
            $referenceDate = Carbon::today();
        }

        $filters = [
            'category' => (string) $request->query('category', ''),
            'show_tasks' => $request->has('show_tasks') ? $request->boolean('show_tasks') : true,
        ];

        $calendar = $this->calendarService->getCalendarData($user, $viewMode, $referenceDate, $filters);

        return view('calendar.index', [
            'viewMode' => $viewMode,
            'referenceDate' => $referenceDate,
            'filters' => $filters,
            'categoryStyles' => $this->calendarService->getCategoryStyles(),
            'dayShortNames' => $this->calendarService->getDayShortNames(),
            ...$calendar,
        ]);
    }
}
