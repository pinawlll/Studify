<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudyPlan>
 */
class StudyPlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => null,
            'title' => fake()->sentence(3),
            'target_notes' => fake()->sentence(8),
            'study_date' => now()->toDateString(),
            'start_time' => '19:00:00',
            'duration_minutes' => 60,
            'status' => 'not_started',
            'completed_at' => null,
        ];
    }
}
