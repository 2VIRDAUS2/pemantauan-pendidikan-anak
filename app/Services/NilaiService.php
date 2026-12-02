<?php

namespace App\Services;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NilaiService
{
    /**
     * Simpan banyak nilai sekaligus. Baris dengan skor kosong dilewati.
     *
     * @param array<string, mixed> $data
     */
    public function storeBatch(array $data): int
    {
        return DB::transaction(function () use ($data): int {
            $tersimpan = 0;

            foreach ($data['nilai'] as $siswaId => $skor) {
                if ($skor === null || $skor === '') {
                    continue;
                }

                $nilai = Nilai::where('siswa_id', $siswaId)
                    ->where('mata_pelajaran', $data['mata_pelajaran'])
                    ->where('jenis_penilaian', $data['jenis_penilaian'])
                    ->whereDate('tanggal_penilaian', $data['tanggal_penilaian'])
                    ->first();

                if ($nilai) {
                    $nilai->update(['skor' => $skor]);
                } else {
                    Nilai::create([
                        'siswa_id' => $siswaId,
                        'mata_pelajaran' => $data['mata_pelajaran'],
                        'jenis_penilaian' => $data['jenis_penilaian'],
                        'tanggal_penilaian' => $data['tanggal_penilaian'],
                        'skor' => $skor,
                    ]);
                }

                $tersimpan++;
            }

            return $tersimpan;
        });
    }

    public function getBySiswa(Siswa $siswa): Collection
    {
        return $siswa->nilais()
            ->orderByDesc('tanggal_penilaian')
            ->orderBy('mata_pelajaran')
            ->orderBy('jenis_penilaian')
            ->get();
    }

    public function getByOrangTua(User $orangTua): Collection
    {
        return Siswa::where('orang_tua_id', $orangTua->id)
            ->with('nilais')
            ->orderBy('nama_siswa')
            ->get();
    }

    public function getByPenilaian(
        string $jenis,
        string $tanggal,
        string $mataPelajaran,
        Collection $siswas
    ): Collection {
        return Nilai::whereIn('siswa_id', $siswas->pluck('id'))
            ->where('jenis_penilaian', $jenis)
            ->whereDate('tanggal_penilaian', $tanggal)
            ->where('mata_pelajaran', $mataPelajaran)
            ->get()
            ->keyBy('siswa_id');
    }

    public function getRecent(int $limit = 10): Collection
    {
        return Nilai::with('siswa')
            ->latest('tanggal_penilaian')
            ->limit($limit)
            ->get();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Nilai $nilai, array $data): Nilai
    {
        $nilai->update($data);

        return $nilai->fresh();
    }

    public function delete(Nilai $nilai): bool
    {
        return $nilai->delete();
    }
}
