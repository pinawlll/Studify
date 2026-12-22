<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\TaskChecklist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TaskChecklistFactory extends Factory
{
    protected $model = TaskChecklist::class;

    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'title' => 'Langkah '.Str::title(Str::random(6)),
            'is_done' => false,
            'sort_order' => rand(0, 10),
        ];
    }
}