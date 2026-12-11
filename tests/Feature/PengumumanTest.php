<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $guru;

    private User $orangTua;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['email_verified_at' => now()]);
        $this->guru = User::factory()->guru()->create(['email_verified_at' => now()]);
        $this->orangTua = User::factory()->orangTua()->create(['email_verified_at' => now()]);

        $kelas = Kelas::create([
            'tahun_angkatan' => 2026,
            'tingkat' => 1,
        ]);

        $this->siswa = Siswa::factory()->forKelas($kelas)->create([
            'orang_tua_id' => $this->orangTua->id,
        ]);
    }

    public function test_admin_dapat_membuat_pengumuman(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pengumuman.store'), [
                'judul' => 'Ujian Semester',
                'isi' => 'Ujian semester dimulai minggu depan.',
                'target_kelas' => '1',
            ])
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengumumans', [
            'pengumum_by' => $this->admin->id,
            'judul' => 'Ujian Semester',
            'target_kelas' => '1',
        ]);
    }

    public function test_target_kelas_harus_angkatan_aktif(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pengumuman.store'), [
                'judul' => 'Target Salah',
                'isi' => 'Kelas tidak ada.',
                'target_kelas' => '99',
            ])
            ->assertSessionHasErrors('target_kelas');

        $this->assertDatabaseCount('pengumumans', 0);
    }

    public function test_guru_dapat_membuat_pengumuman(): void
    {
        $this->actingAs($this->guru)
            ->post(route('pengumuman.store'), [
                'judul' => 'Kerja Kelompok',
                'isi' => 'Kerja kelompok dikumpulkan hari Jumat.',
            ])
            ->assertRedirect(route('pengumuman.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengumumans', [
            'pengumum_by' => $this->guru->id,
            'judul' => 'Kerja Kelompok',
        ]);
    }

    public function test_orang_tua_tidak_dapat_membuat_atau_mengubah_status_pengumuman(): void
    {
        $pengumuman = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Guru',
            'isi' => 'Isi pengumuman.',
            'is_aktif' => true,
        ]);

        $this->actingAs($this->orangTua)
            ->post(route('pengumuman.store'), [
                'judul' => 'Dari Orang Tua',
                'isi' => 'Tidak boleh.',
            ])
            ->assertForbidden();

        $this->actingAs($this->orangTua)
            ->patch(route('pengumuman.toggle', $pengumuman))
            ->assertForbidden();

        $this->assertDatabaseCount('pengumumans', 1);
        $this->assertTrue($pengumuman->fresh()->is_aktif);
    }

    public function test_admin_melihat_form_dan_semua_pengumuman(): void
    {
        $pengumuman = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Nonaktif',
            'isi' => 'Isi pengumuman.',
            'is_aktif' => false,
        ]);

        $this->actingAs($this->admin)
            ->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee('Buat Pengumuman Baru')
            ->assertSee($pengumuman->judul)
            ->assertSee('Kelas 1 · Angkatan 2026');
    }

    public function test_orang_tua_hanya_melihat_pengumuman_aktif_untuk_kelasnya(): void
    {
        $kelasLain = Kelas::create([
            'tahun_angkatan' => 2027,
            'tingkat' => 2,
        ]);

        $global = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Global',
            'isi' => 'Untuk semua kelas.',
            'is_aktif' => true,
        ]);
        $untukKelasnya = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Kelas Satu',
            'isi' => 'Untuk kelas 1.',
            'target_kelas' => '1',
            'is_aktif' => true,
        ]);
        $kelasLainPengumuman = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Kelas Dua',
            'isi' => 'Untuk kelas 2.',
            'target_kelas' => (string) $kelasLain->tingkat,
            'is_aktif' => true,
        ]);
        $nonaktif = Pengumuman::create([
            'pengumum_by' => $this->guru->id,
            'judul' => 'Pengumuman Nonaktif',
            'isi' => 'Tidak tampil.',
            'is_aktif' => false,
        ]);

        $this->actingAs($this->orangTua)
            ->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee($global->judul)
            ->assertSee($untukKelasnya->judul)
            ->assertDontSee($kelasLainPengumuman->judul)
            ->assertDontSee($nonaktif->judul)
            ->assertDontSee('Buat Pengumuman Baru');
    }
}
