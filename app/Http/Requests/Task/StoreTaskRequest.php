<?php

namespace App\Http\Requests\Task;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
            'description' => ['nullable', 'string', 'max:10000'],
            'course_id' => [
                'nullable',
                'integer',
                Rule::exists('courses', 'id')->where('user_id', $userId),
            ],
            'task_type' => ['required', Rule::enum(TaskType::class)],
            'group_members' => ['nullable', 'string', 'max:255'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'reminder_days_before' => ['nullable', 'integer', 'min:0', 'max:30'],
            'checklists' => ['nullable', 'array', 'max:30'],
            'checklists.*' => ['nullable', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 200 karakter.',
            'course_id.exists' => 'Mata kuliah yang dipilih tidak valid atau bukan milik Anda.',
            'task_type.required' => 'Jenis tugas wajib dipilih.',
            'due_at.date' => 'Format tenggat waktu tidak valid.',
            'priority.required' => 'Prioritas tugas wajib dipilih.',
            'status.required' => 'Status tugas wajib dipilih.',
        ];
    }
}
