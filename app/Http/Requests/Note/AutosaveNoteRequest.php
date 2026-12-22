<?php

namespace App\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AutosaveNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'course_id' => [
                'nullable',
                'integer',
                Rule::exists('courses', 'id')->where('user_id', $userId),
            ],
            'content_markdown' => ['nullable', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'expected_updated_at' => ['nullable', 'date'],
        ];
    }
}
