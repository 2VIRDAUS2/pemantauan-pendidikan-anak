<?php

namespace App\Models;

use App\Enums\StatusKelas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_angkatan',
        'tingkat',
        'status',
        'wali_kelas_id',
    ];

    protected function casts(): array
    {
        return [
            'tahun_angkatan' => 'integer',
            'tingkat' => 'integer',
            'status' => StatusKelas::class,
            'wali_kelas_id' => 'integer',
        ];
    }

    /**
     * @param Builder<Kelas> $query
     *
     * @return Builder<Kelas>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', StatusKelas::AKTIF);
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    public function jadwalPelajarans(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    public function isLulus(): bool
    {
        return $this->status === StatusKelas::LULUS;
    }

    public function getNamaAttribute(): string
    {
        $nama = 'Angkatan '.$this->tahun_angkatan;

        return $this->isLulus() ? $nama.' — Lulus' : $nama;
    }
}
