<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Note;
use App\Models\Task;
use App\Models\Schedule;
use App\Models\Material;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GlobalSearchService
{
    /**
     * Search across multiple entities.
     */
    public function search(string $query, int $limit = 50): Collection
    {
        $query = Str::lower($query);
        
        // Search notes
        $notes = Note::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('content_markdown', 'like', "%{$query}%");
        })
        ->limit($limit)
        ->get();

        // Search tasks
        $tasks = Task::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%");
        })
        ->limit($limit)
        ->get();

        // Search courses
        $courses = Course::where(function ($q) use ($query) {
            $q->where('code', 'like', "%{$query}%")
              ->orWhere('name', 'like', "%{$query}%");
        })
        ->limit($limit)
        ->get();

        // Search schedules
        $schedules = Schedule::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%");
        })
        ->limit($limit)
        ->get();

        // Search materials
        $materials = Material::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('content', 'like', "%{$query}%");
        })
        ->limit($limit)
        ->get();

        $allResults = collect([]);
        
        foreach ($notes as $note) {
            $allResults->push([
                'type' => 'note',
                'id' => $note->id,
                'title' => $note->title,
                'context' => 'note',
                'url' => '#',
                'sort' => $note->title,
            ]);
        }
        
        foreach ($tasks as $task) {
            $allResults->push([
                'type' => 'task',
                'id' => $task->id,
                'title' => $task->title,
                'context' => 'task',
                'url' => '#',
                'sort' => $task->title,
            ]);
        }
        
        foreach ($courses as $course) {
            $allResults->push([
                'type' => 'course',
                'id' => $course->id,
                'title' => $course->name,
                'context' => 'course',
                'url' => '#',
                'sort' => $course->name,
            ]);
        }
        
        foreach ($schedules as $schedule) {
            $allResults->push([
                'type' => 'schedule',
                'id' => $schedule->id,
                'title' => $schedule->title,
                'context' => 'schedule',
                'url' => '#',
                'sort' => $schedule->title,
            ]);
        }
        
        foreach ($materials as $material) {
            $allResults->push([
                'type' => 'material',
                'id' => $material->id,
                'title' => $material->title,
                'context' => 'material',
                'url' => '#',
                'sort' => $material->title,
            ]);
        }

        $typePriority = ['course' => 1, 'note' => 2, 'task' => 3, 'schedule' => 4, 'material' => 5];
        
        $sorted = $allResults->sortBy(function ($item) use ($typePriority) {
            return $typePriority[$item['type']] ?? 99;
        })->sortBy('sort')->values();

        return $sorted->take($limit);
    }

    public function searchByType(string $query, string $type, int $limit = 20): Collection
    {
        return collect();
    }
}