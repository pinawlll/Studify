<?php

namespace App\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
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
        $note = $this->route('note');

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
                Rule::notIn([$note?->id]),
                Rule::exists('notes', 'id')->where('user_id', $userId),
            ],
            'icon_emoji' => ['nullable', 'string', 'max:16'],
            'content_markdown' => ['nullable', 'string'],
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
            'parent_note_id.not_in' => 'Catatan tidak boleh menjadi induk bagi dirinya sendiri.',
            'parent_note_id.exists' => 'Halaman induk tidak valid atau bukan milik Anda.',
            'tags.max' => 'Tag maksimal 255 karakter.',
        ];
    }
}
