<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'title' => 'Materi '.Str::title(Str::random(8)),
            'description' => 'Tautan referensi pembelajaran.',
            'type' => 'link',
            'material_category' => 'modul',
            'external_url' => 'https://example.com/'.Str::lower(Str::random(8)),
            'tags' => 'referensi, modul',
            'is_pinned' => false,
        ];
    }
}