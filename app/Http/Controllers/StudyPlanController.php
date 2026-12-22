<?php

namespace App\Http\Controllers;

use App\Enums\StudyPlanStatus;
use App\Http\Requests\StudyPlan\StoreStudyPlanRequest;
use App\Http\Requests\StudyPlan\UpdateStudyPlanRequest;
use App\Http\Requests\StudyPlan\UpdateStudyPlanStatusRequest;
use App\Models\StudyPlan;
use App\Services\StudyPlanService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyPlanController extends Controller
{
    public function __construct(private readonly StudyPlanService $studyPlanService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyPlan::class);

        $user = $request->user();
        $viewMode = $request->query('view', 'list') === 'week' ? 'week' : 'list';

        $dateParam = $request->query('date');
        try {
            $referenceDate = $dateParam ? Carbon::parse($dateParam) : Carbon::today();
        } catch (\Throwable) {
            $referenceDate = Carbon::today();
        }

        $filters = [
            'date' => (string) $request->query('date', ''),
            'course_id' => (string) $request->query('course_id', ''),
            'status' => (string) $request->query('status', ''),
        ];

        return view('study-planner.index', [
            'viewMode' => $viewMode,
            'plans' => $viewMode === 'list' ? $this->studyPlanService->listForUser($user, $filters) : collect(),
            'weeklyData' => $viewMode === 'week' ? $this->studyPlanService->getWeeklyData($user, $referenceDate, $filters) : null,
            'stats' => $this->studyPlanService->getStatsForUser($user),
            'history' => $this->studyPlanService->getRecentCompletedHistory($user),
            'courses' => $this->studyPlanService->getUserCourses($user),
            'statuses' => StudyPlanStatus::cases(),
            'filters' => $filters,
            'referenceDate' => $referenceDate,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', StudyPlan::class);

        return view('study-planner.create', [
            'courses' => $this->studyPlanService->getUserCourses($request->user()),
            'statuses' => StudyPlanStatus::cases(),
            'defaultCourseId' => $request->query('course_id'),
        ]);
    }

    public function store(StoreStudyPlanRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyPlan::class);

        $plan = $this->studyPlanService->createForUser($request->user(), $request->validated());

        return redirect()->route('study-planner.show', $plan)
            ->with('success', 'Rencana belajar berhasil ditambahkan.');
    }

    public function show(StudyPlan $studyPlan): View
    {
        $this->authorize('view', $studyPlan);

        $studyPlan->load('course:id,name,code,icon_emoji');

        return view('study-planner.show', [
            'studyPlan' => $studyPlan,
            'statuses' => StudyPlanStatus::cases(),
        ]);
    }

    public function edit(Request $request, StudyPlan $studyPlan): View
    {
        $this->authorize('update', $studyPlan);

        return view('study-planner.edit', [
            'studyPlan' => $studyPlan,
            'courses' => $this->studyPlanService->getUserCourses($request->user()),
            'statuses' => StudyPlanStatus::cases(),
        ]);
    }

    public function update(UpdateStudyPlanRequest $request, StudyPlan $studyPlan): RedirectResponse
    {
        $this->authorize('update', $studyPlan);

        $this->studyPlanService->updatePlan($studyPlan, $request->validated());

        return redirect()->route('study-planner.show', $studyPlan)
            ->with('success', 'Rencana belajar berhasil diperbarui.');
    }

    public function updateStatus(UpdateStudyPlanStatusRequest $request, StudyPlan $studyPlan): RedirectResponse
    {
        $this->authorize('update', $studyPlan);

        $this->studyPlanService->transitionStatus(
            studyPlan: $studyPlan,
            status: StudyPlanStatus::from($request->validated('status'))
        );

        return back()->with('success', 'Status sesi belajar berhasil diperbarui.');
    }

    public function destroy(StudyPlan $studyPlan): RedirectResponse
    {
        $this->authorize('delete', $studyPlan);

        $this->studyPlanService->deletePlan($studyPlan);

        return redirect()->route('study-planner.index')
            ->with('success', 'Rencana belajar berhasil dihapus.');
    }
}
