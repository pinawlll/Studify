<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CourseService
{
    /**
     * Ambil daftar mata kuliah milik pengguna dengan pencarian, filter semester & status arsip.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $status = $filters['status'] ?? 'active';
        $search = trim((string) ($filters['search'] ?? ''));
        $semester = $filters['semester'] ?? null;

        return Course::ownedBy($user)
            ->withCount([
                'notes' => fn ($q) => $q->where('is_archived', false),
                'tasks',
                'schedules' => fn ($q) => $q->where('is_active', true),
                'materials',
            ])
            ->when($status === 'active', fn ($q) => $q->where('is_archived', false))
            ->when($status === 'archived', fn ($q) => $q->where('is_archived', true))
            ->when($semester !== null && $semester !== '', fn ($q) => $q->where('semester', (int) $semester))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('lecturer', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_pinned')
            ->orderBy('semester')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * Hitung ringkasan statistik mata kuliah pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = Course::ownedBy($user);

        return [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('is_archived', false)->count(),
            'archived' => (clone $base)->where('is_archived', true)->count(),
            'pinned' => (clone $base)->where('is_archived', false)->where('is_pinned', true)->count(),
        ];
    }

    /**
     * Ambil daftar semester yang dimiliki mata kuliah pengguna untuk opsi filter.
     */
    public function getAvailableSemesters(User $user): Collection
    {
        return Course::ownedBy($user)
            ->whereNotNull('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');
    }

    /**
     * Simpan mata kuliah baru milik pengguna.
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data): Course
    {
        return Course::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'lecturer' => $data['lecturer'] ?? null,
            'credits' => $data['credits'] ?? null,
            'room' => $data['room'] ?? null,
            'semester' => $data['semester'] ?? null,
            'icon_emoji' => ($data['icon_emoji'] ?? null) ?: '📘',
            'color_tag' => ($data['color_tag'] ?? null) ?: 'teal',
            'overview_markdown' => $data['overview_markdown'] ?? null,
            'is_pinned' => false,
            'is_archived' => false,
        ]);
    }

    /**
     * Perbarui data mata kuliah.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateCourse(Course $course, array $data): Course
    {
        $course->update([
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'lecturer' => $data['lecturer'] ?? null,
            'credits' => $data['credits'] ?? null,
            'room' => $data['room'] ?? null,
            'semester' => $data['semester'] ?? null,
            'icon_emoji' => ($data['icon_emoji'] ?? null) ?: '📘',
            'color_tag' => ($data['color_tag'] ?? null) ?: 'teal',
            'overview_markdown' => $data['overview_markdown'] ?? null,
        ]);

        return $course->refresh();
    }

    public function togglePin(Course $course): Course
    {
        $course->update(['is_pinned' => ! $course->is_pinned]);

        return $course->refresh();
    }

    public function toggleArchive(Course $course): Course
    {
        $course->update(['is_archived' => ! $course->is_archived]);

        return $course->refresh();
    }

    public function deleteCourse(Course $course): void
    {
        $course->delete();
    }

    /**
     * Kumpulkan seluruh relasi untuk halaman Course Workspace Hub tanpa N+1 query.
     *
     * @return array<string, mixed>
     */
    public function getWorkspaceData(Course $course): array
    {
        $course->load([
            'notes' => fn ($q) => $q->where('is_archived', false)->latest('updated_at'),
            'tasks' => fn ($q) => $q->orderBy('status')->orderBy('due_at'),
            'schedules' => fn ($q) => $q->where('is_active', true)->orderBy('day_of_week')->orderBy('start_time'),
            'materials' => fn ($q) => $q->latest('updated_at'),
        ]);

        $totalTasks = $course->tasks->count();
        $completedTasks = $course->tasks->where('status', TaskStatus::Done)->count();
        $progressPercent = $totalTasks > 0 ? (int) round(($completedTasks / $totalTasks) * 100) : 0;

        return [
            'course' => $course,
            'notes' => $course->notes,
            'tasks' => $course->tasks,
            'schedules' => $course->schedules,
            'materials' => $course->materials,
            'taskProgress' => [
                'total' => $totalTasks,
                'completed' => $completedTasks,
                'percent' => $progressPercent,
            ],
        ];
    }
}
