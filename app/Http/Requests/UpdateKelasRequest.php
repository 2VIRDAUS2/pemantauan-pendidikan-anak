<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Enums\StatusKelas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var \App\Models\Kelas $kelas */
        $kelas = $this->route('kelas');

        $tingkatRules = $kelas->isLulus()
            ? ['sometimes', 'nullable', 'integer', 'between:1,6']
            : [
                'required',
                'integer',
                'between:1,6',
                Rule::unique('kelas', 'tingkat')
                    ->where(fn ($query) => $query->where('status', StatusKelas::AKTIF))
                    ->ignore($kelas->id),
            ];

        return [
            'tahun_angkatan' => [
                'required',
                'integer',
                'digits:4',
                'between:1901,2155',
                Rule::unique('kelas', 'tahun_angkatan')->ignore($kelas->id),
            ],
            'tingkat' => $tingkatRules,
            'wali_kelas_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', Role::GURU),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_angkatan.required' => 'Tahun angkatan wajib diisi.',
            'tahun_angkatan.digits' => 'Tahun angkatan harus 4 digit, misalnya 2026.',
            'tahun_angkatan.unique' => 'Angkatan tahun ini sudah ada.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat.between' => 'Tingkat kelas harus antara 1 sampai 6.',
            'tingkat.unique' => 'Kelas ini sudah dipakai angkatan lain.',
            'wali_kelas_id.exists' => 'Wali kelas harus berupa akun Guru.',
        ];
    }
}
