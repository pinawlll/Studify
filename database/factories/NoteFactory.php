<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NoteFactory extends Factory
{
    protected $model = Note::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'parent_note_id' => null,
            'title' => 'Catatan '.Str::title(Str::random(8)),
            'icon_emoji' => '📝',
            'content_markdown' => '# Catatan'.PHP_EOL.PHP_EOL.'Poin materi kuliah.',
            'template_type' => 'blank',
            'tags' => 'kuliah, catatan',
            'is_pinned' => false,
            'is_archived' => false,
            'last_opened_at' => now(),
        ];
    }
}