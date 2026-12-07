<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');

        return [
            'nisn' => ['required', 'string', 'max:20', Rule::unique('siswas', 'nisn')->ignore($siswa->id)],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'orang_tua_nama' => ['required', 'string', 'max:255'],
            'orang_tua_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($siswa->orang_tua_id),
            ],
            'orang_tua_password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah terdaftar.',
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'orang_tua_nama.required' => 'Nama orang tua wajib diisi.',
            'orang_tua_email.required' => 'Email orang tua wajib diisi.',
            'orang_tua_email.unique' => 'Email orang tua sudah terdaftar.',
            'orang_tua_password.min' => 'Password minimal 8 karakter.',
        ];
    }
}
