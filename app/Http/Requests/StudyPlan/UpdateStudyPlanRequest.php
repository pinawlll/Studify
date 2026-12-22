<?php

namespace App\Http\Requests\StudyPlan;

use App\Enums\StudyPlanStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyPlanRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'course_id' => [
                'nullable',
                'integer',
                Rule::exists('courses', 'id')->where('user_id', $userId),
            ],
            'target_notes' => ['nullable', 'string', 'max:5000'],
            'study_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:720'],
            'status' => ['required', Rule::enum(StudyPlanStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul rencana belajar wajib diisi.',
            'title.max' => 'Judul rencana belajar maksimal 180 karakter.',
            'course_id.exists' => 'Mata kuliah yang dipilih tidak valid atau bukan milik Anda.',
            'study_date.required' => 'Tanggal belajar wajib diisi.',
            'study_date.date' => 'Format tanggal belajar tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai harus HH:MM.',
            'duration_minutes.required' => 'Durasi belajar wajib diisi.',
            'duration_minutes.integer' => 'Durasi belajar harus berupa angka.',
            'duration_minutes.min' => 'Durasi belajar minimal 10 menit.',
            'duration_minutes.max' => 'Durasi belajar maksimal 720 menit (12 jam).',
            'status.required' => 'Status belajar wajib dipilih.',
        ];
    }
}
