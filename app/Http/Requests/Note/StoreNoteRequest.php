<?php

namespace App\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNoteRequest extends FormRequest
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
            'parent_note_id' => [
                'nullable',
                'integer',
                Rule::exists('notes', 'id')->where('user_id', $userId),
            ],
            'icon_emoji' => ['nullable', 'string', 'max:16'],
            'content_markdown' => ['nullable', 'string'],
            'template_type' => ['nullable', 'in:blank,lecture,exam_prep,group_task'],
            'tags' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul catatan wajib diisi.',
            'title.max' => 'Judul catatan maksimal 200 karakter.',
            'course_id.exists' => 'Mata kuliah yang dipilih tidak valid atau bukan milik Anda.',
            'parent_note_id.exists' => 'Halaman induk tidak valid atau bukan milik Anda.',
            'template_type.in' => 'Template catatan tidak valid.',
            'tags.max' => 'Tag maksimal 255 karakter.',
        ];
    }
}
