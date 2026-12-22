<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Course;
use App\Models\Task;
use App\Models\TaskChecklist;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskService
{
    /**
     * Query dasar tugas milik pengguna dengan filter dan sorting.
     *
     * @param  array<string, mixed>  $filters
     */
    private function buildFilteredQuery(User $user, array $filters = []): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $courseId = $filters['course_id'] ?? null;
        $status = $filters['status'] ?? '';
        $priority = $filters['priority'] ?? '';
        $taskType = $filters['task_type'] ?? '';
        $sort = $filters['sort'] ?? 'due_asc';

        $query = Task::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->withCount([
                'checklists',
                'checklists as completed_checklists_count' => fn ($q) => $q->where('is_done', true),
            ])
            ->when($courseId !== null && $courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($priority !== '', fn ($q) => $q->where('priority', $priority))
            ->when($taskType !== '', fn ($q) => $q->where('task_type', $taskType))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('group_members', 'like', "%{$search}%");
                });
            });

        return match ($sort) {
            'due_desc' => $query->orderByRaw('due_at IS NULL')->orderByDesc('due_at'),
            'priority_desc' => $query->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")->orderByRaw('due_at IS NULL')->orderBy('due_at'),
            default => $query->orderByRaw('due_at IS NULL')->orderBy('due_at')->latest('updated_at'),
        };
    }

    /**
     * Daftar tugas terpaginasi untuk List View.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->buildFilteredQuery($user, $filters)
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Kelompokkan tugas ke 3 kolom Kanban.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, Collection>
     */
    public function getBoardColumns(User $user, array $filters = []): array
    {
        $tasks = $this->buildFilteredQuery($user, $filters)->get();

        return [
            TaskStatus::Todo->value => $tasks->filter(fn (Task $t) => $t->status === TaskStatus::Todo)->values(),
            TaskStatus::InProgress->value => $tasks->filter(fn (Task $t) => $t->status === TaskStatus::InProgress)->values(),
            TaskStatus::Done->value => $tasks->filter(fn (Task $t) => $t->status === TaskStatus::Done)->values(),
        ];
    }

    /**
     * Statistik ringkas tugas pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = Task::ownedBy($user);

        return [
            'total' => (clone $base)->count(),
            'todo' => (clone $base)->where('status', TaskStatus::Todo->value)->count(),
            'in_progress' => (clone $base)->where('status', TaskStatus::InProgress->value)->count(),
            'done' => (clone $base)->where('status', TaskStatus::Done->value)->count(),
            'overdue' => (clone $base)
                ->whereIn('status', [TaskStatus::Todo->value, TaskStatus::InProgress->value])
                ->whereNotNull('due_at')
                ->where('due_at', '<', now())
                ->count(),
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
     * Simpan tugas baru beserta sub-tugas checklist awal dalam transaksi DB.
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data): Task
    {
        return DB::transaction(function () use ($user, $data) {
            $status = TaskStatus::from($data['status']);

            $task = Task::create([
                'user_id' => $user->id,
                'course_id' => $data['course_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'task_type' => $data['task_type'],
                'group_members' => $data['task_type'] === 'kelompok' ? ($data['group_members'] ?? null) : null,
                'due_at' => $data['due_at'] ?? null,
                'priority' => $data['priority'],
                'status' => $status->value,
                'reminder_days_before' => $data['reminder_days_before'] ?? 3,
                'completed_at' => $status === TaskStatus::Done ? now() : null,
                'position' => 0,
                'is_pinned' => false,
            ]);

            $items = collect($data['checklists'] ?? [])
                ->map(fn ($title) => trim((string) $title))
                ->filter()
                ->values();

            foreach ($items as $index => $itemTitle) {
                $task->checklists()->create([
                    'user_id' => $user->id,
                    'title' => $itemTitle,
                    'is_done' => false,
                    'sort_order' => $index,
                ]);
            }

            return $task;
        });
    }

    /**
     * Perbarui data tugas.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateTask(Task $task, array $data): Task
    {
        $status = TaskStatus::from($data['status']);
        $completedAt = $status === TaskStatus::Done
            ? ($task->completed_at ?? now())
            : null;

        $task->update([
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'task_type' => $data['task_type'],
            'group_members' => $data['task_type'] === 'kelompok' ? ($data['group_members'] ?? null) : null,
            'due_at' => $data['due_at'] ?? null,
            'priority' => $data['priority'],
            'status' => $status->value,
            'reminder_days_before' => $data['reminder_days_before'] ?? null,
            'completed_at' => $completedAt,
        ]);

        return $task->refresh();
    }

    public function transitionStatus(Task $task, TaskStatus $status, ?int $position = null): Task
    {
        $task->update([
            'status' => $status->value,
            'completed_at' => $status === TaskStatus::Done ? ($task->completed_at ?? now()) : null,
            'position' => $position ?? $task->position,
        ]);

        return $task->refresh();
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }

    public function addChecklist(Task $task, string $title): TaskChecklist
    {
        $nextOrder = ((int) $task->checklists()->max('sort_order')) + 1;

        return $task->checklists()->create([
            'user_id' => $task->user_id,
            'title' => trim($title),
            'is_done' => false,
            'sort_order' => $nextOrder,
        ]);
    }

    public function toggleChecklist(TaskChecklist $checklist): TaskChecklist
    {
        $checklist->update(['is_done' => ! $checklist->is_done]);

        return $checklist->refresh();
    }

    public function updateChecklist(TaskChecklist $checklist, string $title): TaskChecklist
    {
        $checklist->update(['title' => trim($title)]);

        return $checklist->refresh();
    }

    public function deleteChecklist(TaskChecklist $checklist): void
    {
        $checklist->delete();
    }

    /**
     * Hitung progres checklist tugas.
     *
     * @return array<string, int>
     */
    public function getChecklistProgress(Task $task): array
    {
        $total = $task->checklists->count();
        $done = $task->checklists->where('is_done', true)->count();

        return [
            'total' => $total,
            'done' => $done,
            'percent' => $total > 0 ? (int) round(($done / $total) * 100) : 0,
        ];
    }
}
