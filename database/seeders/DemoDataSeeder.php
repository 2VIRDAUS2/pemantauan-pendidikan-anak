<?php

namespace Database\Seeders;

use App\Enums\StatusPengajuan;
use App\Models\PengajuanIzin;
use App\Models\Pengumuman;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoDataSeeder extends Seeder
{
    /**
     * Isi tabel operasional yang masih kosong dengan data contoh.
     * Seeder ini aman dijalankan berulang: tabel yang sudah berisi data dilewati.
     */
    public function run(): void
    {
        $siswa = Siswa::orderBy('id')->get();
        $guru = User::where('role', 'guru')->orderBy('id')->get();
        $admin = User::where('role', 'admin')->orderBy('id')->first();

        if ($siswa->isEmpty() || $guru->isEmpty()) {
            $this->command?->warn('DemoDataSeeder dilewati: siswa atau guru belum tersedia.');

            return;
        }

        $this->seedPresensi($siswa);
        $this->seedPengajuanIzin($siswa, $guru);
        $this->seedPengumuman($guru, $admin);
    }

    private function seedPresensi($siswa): void
    {
        if (Presensi::exists()) {
            $this->command?->info('Presensi sudah berisi data, dilewati.');

            return;
        }

        $tanggal = [];
        $cursor = Carbon::today();

        while (count($tanggal) < 10) {
            if ($cursor->isWeekday()) {
                $tanggal[] = $cursor->copy();
            }

            $cursor->subDay();
        }

        $tanggal = array_reverse($tanggal);
        $pola = ['hadir', 'hadir', 'izin', 'hadir', 'hadir', 'sakit', 'hadir', 'hadir', 'alpha', 'hadir'];

        $rows = [];

        foreach ($siswa as $anak) {
            foreach ($tanggal as $index => $hari) {
                $rows[] = [
                    'siswa_id' => $anak->id,
                    'tanggal' => $hari->toDateString(),
                    'status' => $pola[($index + $anak->id) % count($pola)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        Presensi::insertOrIgnore($rows);

        $this->command?->info('Presensi: '.count($rows).' baris contoh ditambahkan.');
    }

    private function seedPengajuanIzin($siswa, $guru): void
    {
        if (PengajuanIzin::exists()) {
            $this->command?->info('Pengajuan izin sudah berisi data, dilewati.');

            return;
        }

        // PNG 1x1 transparan sebagai contoh berkas bukti.
        $bukti = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9Zl1sAAAAASUVORK5CYII=';

        $contoh = [
            [
                'siswa_id' => $siswa->get(0)->id,
                'verifikator_id' => null,
                'tanggal_izin' => Carbon::tomorrow()->toDateString(),
                'alasan' => 'Menghadiri acara keluarga di luar kota.',
                'status' => StatusPengajuan::PENDING,
            ],
            [
                'siswa_id' => $siswa->get(1 % $siswa->count())->id,
                'verifikator_id' => $guru->get(0)->id,
                'tanggal_izin' => Carbon::today()->subDays(3)->toDateString(),
                'alasan' => 'Demam dan harus beristirahat di rumah.',
                'status' => StatusPengajuan::APPROVED,
            ],
            [
                'siswa_id' => $siswa->get(2 % $siswa->count())->id,
                'verifikator_id' => $guru->get(1 % $guru->count())->id,
                'tanggal_izin' => Carbon::today()->subDays(5)->toDateString(),
                'alasan' => 'Mengikuti lomba di sekolah lain.',
                'status' => StatusPengajuan::REJECTED,
            ],
        ];

        foreach ($contoh as $data) {
            PengajuanIzin::create($data + [
                'file_bukti_data' => $bukti,
                'file_bukti_nama' => 'surat-izin.png',
                'file_bukti_mime' => 'image/png',
            ]);
        }

        $this->command?->info('Pengajuan izin: '.count($contoh).' baris contoh ditambahkan.');
    }

    private function seedPengumuman($guru, $admin): void
    {
        if (Pengumuman::exists()) {
            $this->command?->info('Pengumuman sudah berisi data, dilewati.');

            return;
        }

        $contoh = [
            [
                'pengumum_by' => $admin?->id ?? $guru->get(0)->id,
                'judul' => 'Jadwal UAS Semester Ganjil',
                'isi' => 'Ujian Akhir Semester dilaksanakan mulai 15 Desember. Pastikan siswa mempersiapkan diri dan membawa perlengkapan ujian.',
                'target_kelas' => null,
                'is_aktif' => true,
            ],
            [
                'pengumum_by' => $guru->get(0)->id,
                'judul' => 'Class Meeting Akhir Semester',
                'isi' => 'Class Meeting akan diadakan setelah UAS. Setiap kelas diharapkan menyiapkan tim untuk lomba antar kelas.',
                'target_kelas' => null,
                'is_aktif' => true,
            ],
            [
                'pengumum_by' => $guru->get(1 % $guru->count())->id,
                'judul' => 'Pengingat Pengumpulan Tugas',
                'isi' => 'Tugas Matematika untuk kelas 1 dikumpulkan paling lambat hari Jumat. Terima kasih.',
                'target_kelas' => '1',
                'is_aktif' => true,
            ],
        ];

        foreach ($contoh as $data) {
            Pengumuman::create($data);
        }

        $this->command?->info('Pengumuman: '.count($contoh).' baris contoh ditambahkan.');
    }
}
