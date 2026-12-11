<?php

namespace App\Services;

use App\Enums\StatusKelas;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class KelasService
{
    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Kelas
    {
        return Kelas::create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Kelas $kelas, array $data): Kelas
    {
        $tingkatLama = $kelas->tingkat;

        DB::transaction(function () use ($kelas, $data, $tingkatLama): void {
            $kelas->update($data);

            if (
                ! $kelas->isLulus()
                && isset($data['tingkat'])
                && (int) $data['tingkat'] !== $tingkatLama
            ) {
                $tingkatBaru = (string) $kelas->tingkat;
                $kelas->siswas()->update(['kelas' => $tingkatBaru]);
                // Jaga kolom legacy jadwal tetap sinkron dengan angkatan.
                $kelas->jadwalPelajarans()->update(['kelas' => $tingkatBaru]);
            }
        });

        return $kelas->fresh();
    }

    public function delete(Kelas $kelas): bool
    {
        // Angkatan yang masih berisi siswa tidak boleh dihapus.
        if ($kelas->siswas()->exists()) {
            return false;
        }

        return (bool) $kelas->delete();
    }

    /**
     * Tandai angkatan sebagai lulus tanpa menghapus datanya.
     */
    public function tandaiLulus(Kelas $kelas): ?Kelas
    {
        if ($kelas->isLulus()) {
            return null;
        }

        $kelas->update([
            'status' => StatusKelas::LULUS,
            'tingkat' => max(6, $kelas->tingkat),
        ]);

        return $kelas->fresh();
    }

    /**
     * Naikkan semua angkatan aktif secara serentak.
     * Angkatan di kelas 6 otomatis menjadi lulus.
     *
     * @return array{naik: int, lulus: int}
     */
    public function naikKelasSerentak(): array
    {
        return DB::transaction(function (): array {
            $angkatan = Kelas::aktif()->orderBy('tingkat')->get();

            if ($angkatan->isEmpty()) {
                return ['naik' => 0, 'lulus' => 0];
            }

            /** @var array<int, array{kelas: Kelas, tingkat: int}> $items */
            $items = $angkatan
                ->map(fn (Kelas $kelas): array => [
                    'kelas' => $kelas,
                    'tingkat' => (int) $kelas->tingkat,
                ])
                ->all();

            // Nomor sementara unik agar constraint unik tidak tabrakan saat
            // beberapa angkatan digeser dalam satu transaksi.
            foreach ($items as $index => $item) {
                $item['kelas']->update(['tingkat' => 10 + $index]);
            }

            $naik = 0;
            $lulus = 0;

            foreach ($items as $item) {
                $kelas = $item['kelas'];
                $tingkatLama = $item['tingkat'];

                if ($tingkatLama >= 6) {
                    $kelas->update([
                        'tingkat' => 6,
                        'status' => StatusKelas::LULUS,
                    ]);
                    $kelas->siswas()->update(['kelas' => '6']);
                    $kelas->jadwalPelajarans()->update(['kelas' => '6']);
                    $lulus++;

                    continue;
                }

                $tingkatBaru = $tingkatLama + 1;
                $kelas->update(['tingkat' => $tingkatBaru]);
                $kelas->siswas()->update(['kelas' => (string) $tingkatBaru]);
                $kelas->jadwalPelajarans()->update(['kelas' => (string) $tingkatBaru]);
                $naik++;
            }

            return ['naik' => $naik, 'lulus' => $lulus];
        });
    }
}
