<?php

namespace App\Http\Requests\Material;

use App\Enums\MaterialCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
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
        $material = $this->route('material');
        $needsFile = $this->input('type') === 'file' && (! $material || $material->type !== 'file' || empty($material->file_path));

        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'course_id' => [
                'nullable',
                'integer',
                Rule::exists('courses', 'id')->where('user_id', $userId),
            ],
            'type' => ['required', 'in:file,link'],
            'material_category' => ['required', Rule::enum(MaterialCategory::class)],
            'file' => [
                $needsFile ? 'required' : 'nullable',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/plain,image/jpeg,image/png',
            ],
            'external_url' => ['required_if:type,link', 'nullable', 'url:http,https', 'max:500'],
            'tags' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul materi wajib diisi.',
            'title.max' => 'Judul materi maksimal 200 karakter.',
            'course_id.exists' => 'Mata kuliah yang dipilih tidak valid atau bukan milik Anda.',
            'type.required' => 'Sumber materi wajib dipilih.',
            'material_category.required' => 'Kategori materi wajib dipilih.',
            'file.required' => 'File dokumen wajib diunggah.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.mimes' => 'Format file harus berupa PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, TXT, atau gambar JPG/PNG.',
            'file.mimetypes' => 'Tipe MIME file tidak diizinkan demi keamanan.',
            'external_url.required_if' => 'Tautan URL wajib diisi.',
            'external_url.url' => 'Tautan harus berupa URL yang valid dengan awalan http:// atau https://.',
        ];
    }
}
