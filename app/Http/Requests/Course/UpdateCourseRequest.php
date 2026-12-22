<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-.\s]+$/'],
            'lecturer' => ['nullable', 'string', 'max:120'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:8'],
            'room' => ['nullable', 'string', 'max:80'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:14'],
            'icon_emoji' => ['nullable', 'string', 'max:16'],
            'color_tag' => ['nullable', 'in:teal,blue,amber,emerald,rose,slate'],
            'overview_markdown' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama mata kuliah wajib diisi.',
            'name.max' => 'Nama mata kuliah maksimal 150 karakter.',
            'code.max' => 'Kode mata kuliah maksimal 20 karakter.',
            'code.regex' => 'Kode mata kuliah hanya boleh berisi huruf, angka, spasi, titik, atau tanda hubung.',
            'lecturer.max' => 'Nama dosen maksimal 120 karakter.',
            'credits.integer' => 'Jumlah SKS harus berupa angka.',
            'credits.min' => 'Jumlah SKS minimal 1.',
            'credits.max' => 'Jumlah SKS maksimal 8.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 14.',
            'color_tag.in' => 'Pilihan warna label tidak valid.',
        ];
    }
}
