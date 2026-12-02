<?php

namespace App\Http\Requests;

use App\Enums\MataPelajaran;
use App\Enums\Role;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'kelas' => [
                'required',
                'integer',
                Rule::exists('kelas', 'tingkat')
                    ->where(fn ($query) => $query->where('status', 'aktif')),
            ],
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'mata_pelajaran' => ['required', Rule::enum(MataPelajaran::class)],
            'pengajar_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', Role::GURU),
            ],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $mulai = $this->input('jam_mulai');
            $selesai = $this->input('jam_selesai');

            if (is_string($mulai) && is_string($selesai) && $selesai <= $mulai) {
                $validator->errors()->add('jam_selesai', 'Jam selesai harus setelah jam mulai.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'kelas.required' => 'Kelas harus dipilih.',
            'kelas.exists' => 'Kelas atau angkatan tidak valid.',
            'hari.required' => 'Hari harus dipilih.',
            'hari.in' => 'Hari harus Senin sampai Jumat.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'mata_pelajaran.required' => 'Mata pelajaran harus dipilih.',
            'mata_pelajaran.enum' => 'Mata pelajaran tidak valid.',
            'pengajar_id.exists' => 'Pengajar harus berupa akun Guru.',
        ];
    }
}
