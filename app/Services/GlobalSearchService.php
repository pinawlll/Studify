<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Material;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\StudyPlan;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Collection;

class GlobalSearchService
{
    /**
     * Cari lintas 5 modul milik pengguna yang sedang login.
     *
     * @return array{results: Collection, grouped: array<string, array<int, array<string, mixed>>>}
     */
    public function searchForUser(User $user, string $rawQuery, int $perModuleLimit = 5): array
    {
        $query = trim($rawQuery);
        $perModuleLimit = max(1, min($perModuleLimit, 10));

        if ($query === '') {
            return $this->getQuickSuggestions($user, $perModuleLimit);
        }

        $courses = Course::ownedBy($user)
            ->where('is_archived', false)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('code', 'like', "%{$query}%")
                    ->orWhere('lecturer', 'like', "%{$query}%");
            })
            ->orderByDesc('is_pinned')
            ->orderBy('name')
            ->limit($perModuleLimit)
            ->get(['id', 'name', 'code', 'lecturer', 'icon_emoji']);

        $notes = Note::ownedBy($user)
            ->with('course:id,name')
            ->where('is_archived', false)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('content_markdown', 'like', "%{$query}%")
                    ->orWhere('tags', 'like', "%{$query}%");
            })
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->limit($perModuleLimit)
            ->get(['id', 'course_id', 'title', 'icon_emoji', 'tags']);

        $tasks = Task::ownedBy($user)
            ->with('course:id,name')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderByRaw('due_at IS NULL')
            ->orderBy('due_at')
            ->limit($perModuleLimit)
            ->get(['id', 'course_id', 'title', 'status', 'due_at']);

        $schedules = Schedule::ownedBy($user)
            ->with('course:id,name')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('location', 'like', "%{$query}%")
                    ->orWhereHas('course', fn ($c) => $c->where('name', 'like', "%{$query}%"));
            })
            ->orderBy('start_time')
            ->limit($perModuleLimit)
            ->get(['id', 'course_id', 'title', 'category', 'location', 'start_time']);

        $materials = Material::ownedBy($user)
            ->with('course:id,name')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('original_filename', 'like', "%{$query}%")
                    ->orWhere('tags', 'like', "%{$query}%");
            })
            ->latest('updated_at')
            ->limit($perModuleLimit)
            ->get(['id', 'course_id', 'title', 'type', 'material_category', 'original_filename']);

        $studyPlans = StudyPlan::ownedBy($user)
            ->with('course:id,name')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('target_notes', 'like', "%{$query}%");
            })
            ->orderBy('study_date')
            ->orderBy('start_time')
            ->limit($perModuleLimit)
            ->get(['id', 'course_id', 'title', 'study_date', 'status']);

        return $this->formatResults($courses, $notes, $tasks, $schedules, $materials, $studyPlans);
    }

    /**
     * Saran cepat (Disematkan & Baru Dibuka) ketika input pencarian kosong.
     *
     * @return array{results: Collection, grouped: array<string, array<int, array<string, mixed>>>}
     */
    private function getQuickSuggestions(User $user, int $limit): array
    {
        $courses = Course::ownedBy($user)
            ->where('is_archived', false)
            ->where('is_pinned', true)
            ->orderBy('name')
            ->limit($limit)
            ->get(['id', 'name', 'code', 'lecturer', 'icon_emoji']);

        $notes = Note::ownedBy($user)
            ->with('course:id,name')
            ->where('is_archived', false)
            ->orderByDesc('is_pinned')
            ->latest('last_opened_at')
            ->limit($limit)
            ->get(['id', 'course_id', 'title', 'icon_emoji', 'tags']);

        return $this->formatResults($courses, $notes, collect(), collect(), collect(), collect());
    }

    /**
     * @return array{results: Collection, grouped: array<string, array<int, array<string, mixed>>>}
     */
    private function formatResults(
        Collection $courses,
        Collection $notes,
        Collection $tasks,
        Collection $schedules,
        Collection $materials,
        ?Collection $studyPlans = null
    ): array {
        $grouped = [];
        $flat = collect();

        foreach ($courses as $course) {
            $item = [
                'type' => 'course',
                'module' => 'Mata Kuliah',
                'id' => $course->id,
                'title' => $course->name,
                'subtitle' => collect([$course->code, $course->lecturer])->filter()->implode(' · ') ?: 'Mata Kuliah',
                'url' => route('courses.show', $course),
            ];
            $grouped['Mata Kuliah'][] = $item;
            $flat->push($item);
        }

        foreach ($notes as $note) {
            $item = [
                'type' => 'note',
                'module' => 'Catatan',
                'id' => $note->id,
                'title' => $note->title,
                'subtitle' => $note->course?->name ?? 'Catatan Umum',
                'url' => route('notes.show', $note),
            ];
            $grouped['Catatan'][] = $item;
            $flat->push($item);
        }

        foreach ($tasks as $task) {
            $item = [
                'type' => 'task',
                'module' => 'Tugas',
                'id' => $task->id,
                'title' => $task->title,
                'subtitle' => collect([$task->course?->name, $task->status->label()])->filter()->implode(' · '),
                'url' => route('tasks.show', $task),
            ];
            $grouped['Tugas'][] = $item;
            $flat->push($item);
        }

        foreach ($schedules as $schedule) {
            $item = [
                'type' => 'schedule',
                'module' => 'Jadwal',
                'id' => $schedule->id,
                'title' => $schedule->title,
                'subtitle' => collect([$schedule->category->label(), $schedule->course?->name, $schedule->location])->filter()->implode(' · '),
                'url' => route('schedules.show', $schedule),
            ];
            $grouped['Jadwal'][] = $item;
            $flat->push($item);
        }

        foreach ($materials as $material) {
            $item = [
                'type' => 'material',
                'module' => 'Materi',
                'id' => $material->id,
                'title' => $material->title,
                'subtitle' => collect([$material->material_category->label(), $material->course?->name, $material->original_filename])->filter()->implode(' · '),
                'url' => route('materials.show', $material),
            ];
            $grouped['Materi'][] = $item;
            $flat->push($item);
        }

        foreach ($studyPlans ?? collect() as $plan) {
            $dateStr = $plan->study_date ? $plan->study_date->locale('id')->translatedFormat('d M Y') : null;
            $item = [
                'type' => 'study_plan',
                'module' => 'Study Planner',
                'id' => $plan->id,
                'title' => $plan->title,
                'subtitle' => collect([$dateStr, $plan->status->label(), $plan->course?->name])->filter()->implode(' · '),
                'url' => route('study-planner.show', $plan),
            ];
            $grouped['Study Planner'][] = $item;
            $flat->push($item);
        }

        return [
            'results' => $flat,
            'grouped' => $grouped,
        ];
    }
}
