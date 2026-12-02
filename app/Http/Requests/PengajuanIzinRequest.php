<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengajuanIzinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOrangTua() ?? false;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => [
                'required',
                Rule::exists('siswas', 'id')->where('orang_tua_id', $this->user()?->id),
            ],
            'tanggal_izin' => ['required', 'date', 'after_or_equal:today'],
            'alasan' => ['required', 'string', 'min:10', 'max:500'],
            'file_bukti' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa harus dipilih.',
            'siswa_id.exists' => 'Siswa tidak valid atau bukan anak Anda.',
            'tanggal_izin.required' => 'Tanggal izin wajib diisi.',
            'tanggal_izin.after_or_equal' => 'Tanggal izin harus hari ini atau di masa depan.',
            'alasan.required' => 'Alasan izin wajib diisi.',
            'alasan.min' => 'Alasan izin minimal 10 karakter.',
            'alasan.max' => 'Alasan izin maksimal 500 karakter.',
            'file_bukti.required' => 'Bukti izin wajib diunggah.',
            'file_bukti.mimes' => 'Bukti harus berupa PDF, JPG, JPEG, atau PNG.',
            'file_bukti.max' => 'Ukuran bukti maksimal 5 MB.',
        ];
    }
}
