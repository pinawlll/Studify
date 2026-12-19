<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => \App\Models\Course::factory(),
            'title' => 'Tugas '.Str::title(Str::random(8)),
            'description' => 'Deskripsi tugas untuk kuliah.',
            'task_type' => 'individu',
            'group_members' => null,
            'priority' => 'medium',
            'status' => 'todo',
            'due_at' => now()->addDays(rand(1, 30)),
            'position' => rand(0, 5),
            'reminder_days_before' => 3,
            'is_pinned' => false,
        ];
    }
}