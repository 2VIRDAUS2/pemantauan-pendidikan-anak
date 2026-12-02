<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `kelas` ADD `status` ENUM('aktif', 'lulus') NOT NULL DEFAULT 'aktif' AFTER `tingkat`");
        } else {
            Schema::table('kelas', function ($table): void {
                $table->string('status')->default('aktif')->after('tingkat');
            });
        }

        // MySQL: indeks unik hanya untuk angkatan aktif. Angkatan lulus boleh
        // menyimpan tingkat 6 tanpa menghalangi angkatan lain naik ke kelas 6.
        if ($driver === 'mysql' && ! $this->hasIndex('kelas_tingkat_aktif_unique')) {
            DB::statement("ALTER TABLE `kelas` ADD `tingkat_aktif` TINYINT UNSIGNED GENERATED ALWAYS AS (CASE WHEN `status` = 'aktif' THEN `tingkat` ELSE NULL END) STORED AFTER `status`");
            DB::statement('ALTER TABLE `kelas` ADD UNIQUE INDEX `kelas_tingkat_aktif_unique` (`tingkat_aktif`)');
        }

        // Siswa lama yang belum memiliki angkatan disesuaikan dari mirror `kelas`.
        DB::table('siswas')->whereNull('kelas_id')->orderBy('id')->chunkById(100, function ($siswas): void {
            foreach ($siswas as $siswa) {
                $kelas = DB::table('kelas')
                    ->where('tingkat', $siswa->kelas)
                    ->orderByRaw("CASE WHEN `status` = 'aktif' THEN 0 ELSE 1 END")
                    ->first();

                if ($kelas !== null) {
                    DB::table('siswas')->where('id', $siswa->id)->update(['kelas_id' => $kelas->id]);
                }
            }
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && $this->hasIndex('kelas_tingkat_aktif_unique')) {
            DB::statement('ALTER TABLE `kelas` DROP INDEX `kelas_tingkat_aktif_unique`');
        }

        if (Schema::hasColumn('kelas', 'tingkat_aktif') && DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `kelas` DROP COLUMN `tingkat_aktif`');
        }

        if (Schema::hasColumn('kelas', 'status')) {
            Schema::table('kelas', function ($table): void {
                $table->dropColumn('status');
            });
        }
    }

    private function hasIndex(string $name): bool
    {
        return ! empty(DB::select('SHOW INDEX FROM `kelas` WHERE Key_name = ?', [$name]));
    }
};
