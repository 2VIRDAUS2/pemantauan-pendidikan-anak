<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Wali kelas digunakan sebagai pengajar default untuk mapel umum.
        Schema::table('kelas', function (Blueprint $table): void {
            $table->foreignId('wali_kelas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::table('jadwal_pelajarans', function (Blueprint $table): void {
            $table->foreignId('kelas_id')
                ->nullable()
                ->constrained('kelas')
                ->nullOnDelete();
            $table->index(['kelas_id', 'hari']);
        });

        // guru_id kini opsional: kosong berarti pengajar = wali kelas.
        Schema::table('jadwal_pelajarans', function (Blueprint $table): void {
            $table->dropForeign(['guru_id']);
        });

        Schema::table('jadwal_pelajarans', function (Blueprint $table): void {
            $table->foreignId('guru_id')->nullable()->change();
            $table->foreign('guru_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        DB::table('jadwal_pelajarans')
            ->whereNull('kelas_id')
            ->orderBy('id')
            ->chunkById(100, function ($jadwals): void {
                foreach ($jadwals as $jadwal) {
                    $kelas = DB::table('kelas')
                        ->where('tingkat', $jadwal->kelas)
                        ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
                        ->first();

                    if ($kelas !== null) {
                        DB::table('jadwal_pelajarans')
                            ->where('id', $jadwal->id)
                            ->update(['kelas_id' => $kelas->id]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('jadwal_pelajarans', function (Blueprint $table): void {
            $table->dropForeign(['guru_id']);
            $table->dropForeign(['kelas_id']);
            $table->dropIndex(['kelas_id', 'hari']);
            $table->dropColumn(['kelas_id']);
        });

        Schema::table('jadwal_pelajarans', function (Blueprint $table): void {
            $table->foreignId('guru_id')->nullable(false)->change();
            $table->foreign('guru_id')->references('id')->on('users');
        });

        Schema::table('kelas', function (Blueprint $table): void {
            $table->dropForeign(['wali_kelas_id']);
            $table->dropColumn(['wali_kelas_id']);
        });
    }
};
