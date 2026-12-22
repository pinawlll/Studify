<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\StoreTaskChecklistRequest;
use App\Models\Task;
use App\Models\TaskChecklist;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;

class TaskChecklistController extends Controller
{
    public function __construct(private readonly TaskService $taskService) {}

    public function store(StoreTaskChecklistRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('manageChecklists', $task);

        $this->taskService->addChecklist($task, $request->validated('title'));

        return back()->with('success', 'Checklist berhasil ditambahkan.');
    }

    public function toggle(Task $task, TaskChecklist $checklist): RedirectResponse
    {
        $this->authorize('manageChecklists', $task);
        abort_if($checklist->task_id !== $task->id, 404);

        $this->taskService->toggleChecklist($checklist);

        return back()->with('success', 'Status checklist diperbarui.');
    }

    public function update(StoreTaskChecklistRequest $request, Task $task, TaskChecklist $checklist): RedirectResponse
    {
        $this->authorize('manageChecklists', $task);
        abort_if($checklist->task_id !== $task->id, 404);

        $this->taskService->updateChecklist($checklist, $request->validated('title'));

        return back()->with('success', 'Checklist berhasil diperbarui.');
    }

    public function destroy(Task $task, TaskChecklist $checklist): RedirectResponse
    {
        $this->authorize('manageChecklists', $task);
        abort_if($checklist->task_id !== $task->id, 404);

        $this->taskService->deleteChecklist($checklist);

        return back()->with('success', 'Checklist berhasil dihapus.');
    }
}
