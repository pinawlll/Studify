<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'code' => strtoupper(Str::random(6)),
            'name' => 'Mata Kuliah '.Str::title(Str::random(8)),
            'lecturer' => fake()->name(),
            'credits' => fake()->numberBetween(2, 4),
            'room' => 'Ruang '.fake()->numberBetween(1, 20),
            'semester' => fake()->numberBetween(1, 14),
            'icon_emoji' => '📘',
            'color_tag' => 'teal',
            'overview_markdown' => 'Ringkasan silabus mata kuliah.',
            'is_pinned' => false,
            'is_archived' => false,
        ];
    }
}