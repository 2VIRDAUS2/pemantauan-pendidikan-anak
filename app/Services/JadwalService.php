<?php

namespace App\Services;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use Illuminate\Support\Collection;

class JadwalService
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    /**
     * Terima model Kelas (disarankan) atau string tingkat kelas dari data lama.
     */
    public function getByKelas(Kelas|string|null $kelas): Collection
    {
        $query = JadwalPelajaran::with(['guru', 'angkatan.waliKelas']);

        if (is_string($kelas)) {
            $angkatan = Kelas::aktif()->where('tingkat', $kelas)->first();
            $query = $angkatan !== null
                ? $query->where('kelas_id', $angkatan->id)
                : $query->where('kelas', $kelas);
        } elseif ($kelas !== null) {
            $query = $query->where('kelas_id', $kelas->id);
        } else {
            return collect();
        }

        $urutanHari = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5];

        return $query->get()
            ->sortBy([
                fn ($a, $b) => ($urutanHari[$a->hari] ?? 99) <=> ($urutanHari[$b->hari] ?? 99),
                fn ($a, $b) => $a->jam_mulai <=> $b->jam_mulai,
            ])
            ->groupBy('hari');
    }

    /**
     * @return array<int, string>
     */
    public function getHariList(): array
    {
        return self::HARI;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function store(array $data): JadwalPelajaran
    {
        $angkatan = Kelas::aktif()
            ->where('tingkat', $data['kelas'])
            ->firstOrFail();

        return JadwalPelajaran::create([
            'kelas_id' => $angkatan->id,
            'kelas' => (string) $angkatan->tingkat,
            'hari' => $data['hari'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'mata_pelajaran' => $data['mata_pelajaran'],
            // Kosong = wali kelas; diisi = pengajar khusus (mis. Agama/PJOK).
            'guru_id' => ! empty($data['pengajar_id']) ? (int) $data['pengajar_id'] : null,
        ]);
    }

    public function delete(JadwalPelajaran $jadwal): bool
    {
        return (bool) $jadwal->delete();
    }
}
