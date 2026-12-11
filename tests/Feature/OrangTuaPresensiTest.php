<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrangTuaPresensiTest extends TestCase
{
    use RefreshDatabase;

    private User $orangTua;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orangTua = User::factory()->orangTua()->create([
            'email_verified_at' => now(),
        ]);

        $kelas = Kelas::create([
            'tahun_angkatan' => 2026,
            'tingkat' => 1,
        ]);

        $this->siswa = Siswa::factory()->forKelas($kelas)->create([
            'orang_tua_id' => $this->orangTua->id,
        ]);

        foreach (['hadir', 'hadir', 'izin', 'sakit', 'alpha'] as $index => $status) {
            Presensi::create([
                'siswa_id' => $this->siswa->id,
                'tanggal' => now()->subDays($index)->toDateString(),
                'status' => $status,
            ]);
        }
    }

    public function test_orang_tua_dapat_melihat_daftar_presensi_anaknya(): void
    {
        $this->actingAs($this->orangTua)
            ->get(route('orang-tua.presensi.index'))
            ->assertOk()
            ->assertSee($this->siswa->nama_siswa)
            ->assertSee('Lihat Presensi')
            ->assertSee('5 hari tercatat');
    }

    public function test_orang_tua_dapat_melihat_detail_presensi_anaknya(): void
    {
        $this->actingAs($this->orangTua)
            ->get(route('orang-tua.presensi.show', $this->siswa))
            ->assertOk()
            ->assertSee('Riwayat Presensi')
            ->assertSee($this->siswa->nama_siswa)
            ->assertSee('Hadir')
            ->assertSee('Izin')
            ->assertSee('Sakit')
            ->assertSee('Alpha');
    }

    public function test_orang_tua_tidak_dapat_membuka_presensi_anak_orang_lain(): void
    {
        $orangTuaLain = User::factory()->orangTua()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($orangTuaLain)
            ->get(route('orang-tua.presensi.show', $this->siswa))
            ->assertForbidden();
    }

    public function test_halaman_nilai_tidak_lagi_menampilkan_presensi(): void
    {
        $this->actingAs($this->orangTua)
            ->get(route('orang-tua.nilai.show', $this->siswa))
            ->assertOk()
            ->assertSee('Daftar Nilai')
            ->assertDontSee('Riwayat Presensi');
    }
}
