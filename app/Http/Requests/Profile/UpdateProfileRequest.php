<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,'.$this->user()->id,
            'nim' => 'nullable|string|max:30|unique:users,nim,'.$this->user()->id,
            'prodi' => 'nullable|string|max:100',
            'fakultas' => 'nullable|string|max:120',
            'current_semester' => 'nullable|integer|min:1|max:14',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'nim.unique' => 'NIM sudah terdaftar.',
        ];
    }
}