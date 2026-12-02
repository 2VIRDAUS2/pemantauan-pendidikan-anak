<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nisn' => ['required', 'string', 'max:20', 'unique:siswas,nisn'],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'orang_tua_nama' => ['required', 'string', 'max:255'],
            'orang_tua_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'orang_tua_password' => ['required', 'string', 'min:8'],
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
            'orang_tua_password.required' => 'Password orang tua wajib diisi.',
            'orang_tua_password.min' => 'Password minimal 8 karakter.',
        ];
    }
}
