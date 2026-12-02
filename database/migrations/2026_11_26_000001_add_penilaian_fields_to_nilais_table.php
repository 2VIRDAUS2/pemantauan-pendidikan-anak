<?php

use App\Enums\JenisPenilaian;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data nilai lama dihapus sesuai arahan; skema lama hanya menyimpan satu nilai per mapel.
        DB::table('nilais')->delete();

        Schema::table('nilais', function (Blueprint $table) {
            if (! Schema::hasColumn('nilais', 'jenis_penilaian')) {
                $table->string('jenis_penilaian', 30)
                    ->default(JenisPenilaian::ULANGAN_HARIAN->value)
                    ->after('mata_pelajaran');
            }

            if (! Schema::hasColumn('nilais', 'tanggal_penilaian')) {
                $table->date('tanggal_penilaian')
                    ->default(now()->toDateString())
                    ->after('jenis_penilaian');
            }

            // Indeks baru harus dibuat lebih dulu: MySQL memakai indeks ber-awal siswa_id untuk FK.
            if (! Schema::hasIndex('nilais', 'nilais_siswa_mapel_jenis_tanggal_unique', 'unique')) {
                $table->unique(
                    ['siswa_id', 'mata_pelajaran', 'jenis_penilaian', 'tanggal_penilaian'],
                    'nilais_siswa_mapel_jenis_tanggal_unique'
                );
            }

            if (Schema::hasIndex('nilais', 'nilais_siswa_id_mata_pelajaran_unique', 'unique')) {
                $table->dropUnique(['siswa_id', 'mata_pelajaran']);
            }
        });
    }

    public function down(): void
    {
        DB::table('nilais')->delete();

        Schema::table('nilais', function (Blueprint $table) {
            if (! Schema::hasIndex('nilais', 'nilais_siswa_id_mata_pelajaran_unique', 'unique')) {
                $table->unique(['siswa_id', 'mata_pelajaran']);
            }

            if (Schema::hasIndex('nilais', 'nilais_siswa_mapel_jenis_tanggal_unique', 'unique')) {
                $table->dropUnique('nilais_siswa_mapel_jenis_tanggal_unique');
            }

            if (Schema::hasColumn('nilais', 'jenis_penilaian')) {
                $table->dropColumn('jenis_penilaian');
            }

            if (Schema::hasColumn('nilais', 'tanggal_penilaian')) {
                $table->dropColumn('tanggal_penilaian');
            }
        });
    }
};
