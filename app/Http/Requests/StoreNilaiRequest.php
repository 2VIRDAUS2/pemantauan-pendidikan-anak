<?php

namespace App\Http\Requests;

use App\Enums\JenisPenilaian;
use App\Enums\MataPelajaran;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_penilaian' => ['required', Rule::enum(JenisPenilaian::class)],
            'tanggal_penilaian' => ['required', 'date_format:Y-m-d'],
            'kelas' => ['required', 'integer', Rule::exists('kelas', 'tingkat')
                ->where(fn ($query) => $query->where('status', 'aktif'))],
            'mata_pelajaran' => ['required', Rule::enum(MataPelajaran::class)],
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $angkatan = Kelas::aktif()
                ->where('tingkat', $this->input('kelas'))
                ->first();

            if ($angkatan === null) {
                return;
            }

            foreach (array_keys($this->input('nilai', [])) as $siswaId) {
                if (! Siswa::whereKey($siswaId)->where('kelas_id', $angkatan->id)->exists()) {
                    $validator->errors()->add('nilai', 'Siswa harus sesuai dengan angkatan yang dipilih.');
                    break;
                }
            }
        }];
    }

    public function messages(): array
    {
        return [
            'jenis_penilaian.required' => 'Jenis penilaian harus dipilih.',
            'tanggal_penilaian.required' => 'Tanggal penilaian wajib dipilih.',
            'tanggal_penilaian.date_format' => 'Format tanggal penilaian tidak valid.',
            'kelas.required' => 'Kelas harus dipilih.',
            'kelas.exists' => 'Kelas atau angkatan tidak valid.',
            'mata_pelajaran.required' => 'Mata pelajaran harus dipilih.',
            'nilai.required' => 'Minimal satu nilai harus diisi.',
            'nilai.min' => 'Minimal satu nilai harus diisi.',
            'nilai.*.numeric' => 'Skor harus berupa angka.',
            'nilai.*.min' => 'Skor minimal 0.',
            'nilai.*.max' => 'Skor maksimal 100.',
        ];
    }
}
