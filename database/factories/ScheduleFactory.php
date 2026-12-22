<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'title' => 'Jadwal '.Str::title(Str::random(8)),
            'category' => 'kuliah',
            'schedule_type' => 'recurring',
            'day_of_week' => rand(1, 5),
            'start_time' => '08:00:00',
            'end_time' => '09:40:00',
            'location' => 'Ruang '.fake()->numberBetween(1, 20),
            'color_tag' => 'teal',
            'is_active' => true,
        ];
    }
}