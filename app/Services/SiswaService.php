<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SiswaService
{
    /**
     * Buat siswa beserta akun orang tuanya dalam satu transaksi.
     *
     * @param array<string, mixed> $data
     */
    public function createForKelas(Kelas $kelas, array $data): Siswa
    {
        return DB::transaction(function () use ($kelas, $data): Siswa {
            $orangTua = User::create([
                'name' => $data['orang_tua_nama'],
                'email' => $data['orang_tua_email'],
                'password' => $data['orang_tua_password'],
                'role' => Role::ORANG_TUA,
                'email_verified_at' => now(),
            ]);

            return Siswa::create([
                'orang_tua_id' => $orangTua->id,
                'kelas_id' => $kelas->id,
                'nisn' => $data['nisn'],
                'nama_siswa' => $data['nama_siswa'],
                'kelas' => (string) $kelas->tingkat,
            ]);
        });
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Siswa $siswa, array $data): Siswa
    {
        DB::transaction(function () use ($siswa, $data): void {
            $siswa->update([
                'nisn' => $data['nisn'],
                'nama_siswa' => $data['nama_siswa'],
            ]);

            $orangTua = $siswa->orangTua;
            $orangTuaData = [
                'name' => $data['orang_tua_nama'],
                'email' => $data['orang_tua_email'],
            ];

            if (! empty($data['orang_tua_password'])) {
                $orangTuaData['password'] = $data['orang_tua_password'];
            }

            $orangTua->update($orangTuaData);
        });

        return $siswa->fresh();
    }

    public function delete(Siswa $siswa): bool
    {
        return DB::transaction(function () use ($siswa): bool {
            $orangTua = $siswa->orangTua;

            $deleted = (bool) $siswa->delete();

            // Akun orang tua dihapus hanya jika tidak ada siswa lain yang masih terhubung.
            if ($deleted && $orangTua && ! $orangTua->siswas()->exists()) {
                $orangTua->delete();
            }

            return $deleted;
        });
    }
}
