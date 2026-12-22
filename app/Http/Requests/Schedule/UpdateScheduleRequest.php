<?php

namespace App\Http\Requests\Schedule;

use App\Enums\ScheduleCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScheduleRequest extends FormRequest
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
            'category' => ['required', Rule::enum(ScheduleCategory::class)],
            'schedule_type' => ['required', 'in:recurring,one_time'],
            'day_of_week' => ['required_if:schedule_type,recurring', 'nullable', 'integer', 'min:1', 'max:7'],
            'event_date' => ['required_if:schedule_type,one_time', 'nullable', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:150'],
            'notes_short' => ['nullable', 'string', 'max:300'],
            'color_tag' => ['nullable', 'in:teal,blue,amber,emerald,rose,slate'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul jadwal wajib diisi.',
            'title.max' => 'Judul jadwal maksimal 180 karakter.',
            'course_id.exists' => 'Mata kuliah yang dipilih tidak valid atau bukan milik Anda.',
            'category.required' => 'Kategori jadwal wajib dipilih.',
            'schedule_type.required' => 'Tipe jadwal wajib dipilih.',
            'day_of_week.required_if' => 'Hari wajib dipilih untuk jadwal rutin mingguan.',
            'event_date.required_if' => 'Tanggal wajib diisi untuk jadwal satu kali.',
            'event_date.date' => 'Format tanggal jadwal tidak valid.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai harus HH:MM.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Format jam selesai harus HH:MM.',
            'end_time.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
        ];
    }
}
