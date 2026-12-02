<?php

namespace Tests\Feature;

use App\Enums\StatusKelas;
use App\Models\Kelas;
use App\Models\PengajuanIzin;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruKelasTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->guru()->create([
            'email_verified_at' => now(),
        ]);
    }

    public function test_absensi_menampilkan_tahun_angkatan_di_bawah_pilihan_kelas(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);
        $siswa = Siswa::factory()->forKelas($kelas)->create(['nama_siswa' => 'Siswa Tiga']);

        $lain = Kelas::create(['tahun_angkatan' => 2025, 'tingkat' => 4]);
        Siswa::factory()->forKelas($lain)->create(['nama_siswa' => 'Siswa Empat']);

        $this->actingAs($this->guru)
            ->get(route('guru.presensi.index', ['kelas' => 3]))
            ->assertOk()
            ->assertSee('Angkatan 2026')
            ->assertSee('Siswa Tiga')
            ->assertDontSee('Siswa Empat')
            ->assertSee('name="presensi['.$siswa->id.']', false);
    }

    public function test_guru_dapat_mengambil_alih_kelas_lain(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2024, 'tingkat' => 5]);
        Siswa::factory()->forKelas($kelas)->create(['nama_siswa' => 'Siswa Lima']);

        $this->actingAs($this->guru)
            ->get(route('guru.presensi.index', ['kelas' => 5]))
            ->assertOk()
            ->assertSee('Angkatan 2024')
            ->assertSee('Siswa Lima');
    }

    public function test_absensi_menolak_siswa_dari_angkatan_lain(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);
        $lain = Kelas::create(['tahun_angkatan' => 2025, 'tingkat' => 4]);
        $siswaLain = Siswa::factory()->forKelas($lain)->create();

        $this->actingAs($this->guru)
            ->post(route('guru.presensi.update'), [
                'kelas' => 3,
                'tanggal' => now()->toDateString(),
                'presensi' => [$siswaLain->id => ['status' => 'hadir']],
            ])
            ->assertSessionHasErrors('presensi');

        $this->assertDatabaseCount('presensis', 0);
    }

    public function test_perizinan_hanya_menampilkan_pengajuan_pada_angkatan_terpilih(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);
        $siswa = Siswa::factory()->forKelas($kelas)->create(['nama_siswa' => 'Pemohon Tiga']);

        $lain = Kelas::create(['tahun_angkatan' => 2025, 'tingkat' => 4]);
        $siswaLain = Siswa::factory()->forKelas($lain)->create(['nama_siswa' => 'Pemohon Empat']);

        PengajuanIzin::factory()->create(['siswa_id' => $siswa->id]);
        PengajuanIzin::factory()->create(['siswa_id' => $siswaLain->id]);

        $this->actingAs($this->guru)
            ->get(route('guru.verifikasi-izin.index', ['kelas' => 3]))
            ->assertOk()
            ->assertSee('Perizinan Siswa')
            ->assertSee('Angkatan 2026')
            ->assertSee('Pemohon Tiga')
            ->assertDontSee('Pemohon Empat');
    }

    public function test_input_nilai_menampilkan_angkatan_pada_langkah_kelas(): void
    {
        Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);

        $this->actingAs($this->guru)
            ->get(route('guru.nilai.index', [
                'jenis' => 'tugas',
                'tanggal' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Kelas 3')
            ->assertSee('Angkatan 2026');
    }

    public function test_angkatan_lulus_tidak_muncul_di_pilihan_kelas_guru(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2020, 'tingkat' => 6]);
        $kelas->update(['status' => StatusKelas::LULUS]);

        $this->actingAs($this->guru)
            ->get(route('guru.presensi.index'))
            ->assertOk()
            ->assertDontSee('Angkatan 2020')
            ->assertDontSee('Kelas 6');
    }
}
