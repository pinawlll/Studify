<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Requests\Task\UpdateTaskStatusRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Task::class);

        $user = $request->user();
        $viewMode = $request->query('view', 'list') === 'kanban' ? 'kanban' : 'list';
        $filters = [
            'search' => $request->query('search', ''),
            'course_id' => $request->query('course_id', ''),
            'status' => $request->query('status', ''),
            'priority' => $request->query('priority', ''),
            'task_type' => $request->query('task_type', ''),
            'sort' => $request->query('sort', 'due_asc'),
        ];

        return view('tasks.index', [
            'viewMode' => $viewMode,
            'tasks' => $viewMode === 'list' ? $this->taskService->listForUser($user, $filters) : collect(),
            'boardColumns' => $viewMode === 'kanban' ? $this->taskService->getBoardColumns($user, $filters) : [],
            'stats' => $this->taskService->getStatsForUser($user),
            'courses' => $this->taskService->getUserCourses($user),
            'filters' => $filters,
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'taskTypes' => TaskType::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Task::class);

        return view('tasks.create', [
            'courses' => $this->taskService->getUserCourses($request->user()),
            'defaultCourseId' => $request->query('course_id'),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'taskTypes' => TaskType::cases(),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->createForUser($request->user(), $request->validated());

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        $task->load([
            'course:id,name,code,icon_emoji',
            'checklists' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ]);

        return view('tasks.show', [
            'task' => $task,
            'checklistProgress' => $this->taskService->getChecklistProgress($task),
            'statuses' => TaskStatus::cases(),
        ]);
    }

    public function edit(Request $request, Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'courses' => $this->taskService->getUserCourses($request->user()),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'taskTypes' => TaskType::cases(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $this->taskService->updateTask($task, $request->validated());

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): JsonResponse|RedirectResponse
    {
        $this->authorize('updateStatus', $task);

        $updated = $this->taskService->transitionStatus(
            task: $task,
            status: TaskStatus::from($request->validated('status')),
            position: $request->validated('position')
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $updated->status->value,
                'label' => $updated->status->label(),
                'completed_at' => $updated->completed_at?->toIso8601String(),
            ]);
        }

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->deleteTask($task);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
