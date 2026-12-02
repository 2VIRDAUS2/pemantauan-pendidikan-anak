<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'mata_pelajaran',
        'guru_id',
    ];

    protected function casts(): array
    {
        return [
            'kelas_id' => 'integer',
            'guru_id' => 'integer',
        ];
    }

    public function angkatan(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Pengajar khusus bila diisi, jika kosong maka wali kelas angkatan.
     */
    public function getPengajarAttribute(): ?User
    {
        return $this->guru ?? $this->angkatan?->waliKelas;
    }

    public function getPengajarLabelAttribute(): string
    {
        $nama = $this->pengajar?->name ?? 'Belum ditentukan';

        return $this->guru_id === null ? 'Wali Kelas: '.$nama : 'Pengajar: '.$nama;
    }

    public function scopeForKelas($query, string $kelas)
    {
        return $query->where('kelas', $kelas);
    }

    public function scopeForHari($query, string $hari)
    {
        return $query->where('hari', $hari);
    }
}
