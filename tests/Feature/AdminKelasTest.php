<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusKelas;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminKelasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'email_verified_at' => now(),
        ]);
    }

    public function test_dashboard_mengarahkan_admin_ke_halaman_admin(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Kelas / Angkatan');
    }

    public function test_admin_dapat_menambah_angkatan(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.kelas.store'), [
            'tahun_angkatan' => '2026',
            'tingkat' => '1',
        ]);

        $kelas = Kelas::first();
        $response->assertRedirect(route('admin.kelas.show', $kelas));
        $this->assertDatabaseHas('kelas', [
            'tahun_angkatan' => 2026,
            'tingkat' => 1,
        ]);
    }

    public function test_tahun_angkatan_duplikat_ditolak(): void
    {
        Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 1]);

        $this->actingAs($this->admin)->post(route('admin.kelas.store'), [
            'tahun_angkatan' => '2026',
            'tingkat' => '2',
        ])->assertSessionHasErrors('tahun_angkatan');

        $this->assertDatabaseCount('kelas', 1);
    }

    public function test_tingkat_sama_tidak_boleh_dipakai_dua_angkatan_aktif(): void
    {
        Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);

        $this->actingAs($this->admin)->post(route('admin.kelas.store'), [
            'tahun_angkatan' => '2025',
            'tingkat' => '3',
        ])->assertSessionHasErrors('tingkat');

        $this->assertDatabaseCount('kelas', 1);
    }

    public function test_admin_dapat_menambah_siswa_dan_akun_orang_tua_sekaligus(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 3]);

        $response = $this->actingAs($this->admin)->post(route('admin.siswa.store', $kelas), [
            'nisn' => '20260001',
            'nama_siswa' => 'Siswa Baru',
            'orang_tua_nama' => 'Orang Tua Baru',
            'orang_tua_email' => 'ortu.baru@example.com',
            'orang_tua_password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.kelas.show', $kelas));
        $response->assertSessionHas('success');

        $siswa = Siswa::where('nisn', '20260001')->first();
        $this->assertNotNull($siswa);
        $this->assertSame($kelas->id, $siswa->kelas_id);
        $this->assertSame('3', $siswa->kelas);

        $orangTua = User::where('email', 'ortu.baru@example.com')->first();
        $this->assertNotNull($orangTua);
        $this->assertSame(Role::ORANG_TUA, $orangTua->role);
        $this->assertTrue(Hash::check('password123', $orangTua->password));
        $this->assertSame($orangTua->id, $siswa->orang_tua_id);
    }

    public function test_nisn_duplikat_ditolak(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 1]);
        Siswa::factory()->create(['kelas_id' => $kelas->id, 'nisn' => '20260001']);
        $jumlahSebelum = User::count();

        $this->actingAs($this->admin)->post(route('admin.siswa.store', $kelas), [
            'nisn' => '20260001',
            'nama_siswa' => 'Siswa Duplikat',
            'orang_tua_nama' => 'Orang Tua',
            'orang_tua_email' => 'duplikat@example.com',
            'orang_tua_password' => 'password123',
        ])->assertSessionHasErrors('nisn');

        $this->assertSame($jumlahSebelum, User::count());
        $this->assertDatabaseMissing('users', ['email' => 'duplikat@example.com']);
    }

    public function test_naik_kelas_serentak_menggeser_semua_angkatan_dan_siswanya(): void
    {
        $kelas1 = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 1]);
        $kelas2 = Kelas::create(['tahun_angkatan' => 2025, 'tingkat' => 2]);
        $siswa1 = Siswa::factory()->forKelas($kelas1)->create();
        $siswa2 = Siswa::factory()->forKelas($kelas2)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.kelas.naik-kelas-serentak'))
            ->assertSessionHas('success');

        $this->assertSame(2, $kelas1->fresh()->tingkat);
        $this->assertSame(3, $kelas2->fresh()->tingkat);
        $this->assertSame('2', $siswa1->fresh()->kelas);
        $this->assertSame('3', $siswa2->fresh()->kelas);
    }

    public function test_edit_tingkat_juga_menyinkronkan_kelas_siswa(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 1]);
        $siswa = Siswa::factory()->create(['kelas_id' => $kelas->id, 'kelas' => '1']);

        $this->actingAs($this->admin)->patch(route('admin.kelas.update', $kelas), [
            'tahun_angkatan' => '2026',
            'tingkat' => '4',
        ])->assertSessionHas('success');

        $this->assertSame(4, $kelas->fresh()->tingkat);
        $this->assertSame('4', $siswa->fresh()->kelas);
    }

    public function test_angkatan_di_kelas_enam_menjadi_lulus_saat_naik_kelas_serentak(): void
    {
        $lulus = Kelas::create(['tahun_angkatan' => 2020, 'tingkat' => 6]);
        $aktif = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 5]);
        $siswa = Siswa::factory()->forKelas($aktif)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.kelas.naik-kelas-serentak'))
            ->assertSessionHas('success')
            ->assertSessionHas('success', fn (string $pesan): bool => str_contains($pesan, 'lulus'));

        $this->assertSame(6, $lulus->fresh()->tingkat);
        $this->assertSame(StatusKelas::LULUS, $lulus->fresh()->status);
        $this->assertSame(6, $aktif->fresh()->tingkat);
        $this->assertSame(StatusKelas::AKTIF, $aktif->fresh()->status);
        $this->assertSame('6', $siswa->fresh()->kelas);
    }

    public function test_admin_dapat_menandai_angkatan_lulus(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2020, 'tingkat' => 6]);

        $this->actingAs($this->admin)
            ->post(route('admin.kelas.tandai-lulus', $kelas))
            ->assertSessionHas('success');

        $this->assertSame(StatusKelas::LULUS, $kelas->fresh()->status);
        $this->assertStringContainsString('Lulus', $kelas->fresh()->nama);
    }

    public function test_angkatan_berisi_siswa_tidak_bisa_dihapus(): void
    {
        $kelas = Kelas::create(['tahun_angkatan' => 2026, 'tingkat' => 1]);
        Siswa::factory()->create(['kelas_id' => $kelas->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.kelas.destroy', $kelas))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);
    }

    public function test_guru_tidak_dapat_mengakses_halaman_admin(): void
    {
        $guru = User::factory()->guru()->create(['email_verified_at' => now()]);

        $this->actingAs($guru)
            ->get(route('admin.kelas.index'))
            ->assertForbidden();
    }

    public function test_admin_dapat_mengakses_halaman_guru_dan_orang_tua(): void
    {
        $this->actingAs($this->admin)
            ->get(route('guru.nilai.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('orang-tua.nilai.index'))
            ->assertOk();
    }
}
