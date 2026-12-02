<?php

namespace Tests\Feature;

use App\Enums\JenisPenilaian;
use App\Enums\MataPelajaran;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InputNilaiTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;

    /** @var array<int, Kelas> */
    private array $kelas = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->guru = User::factory()->guru()->create([
            'email_verified_at' => now(),
        ]);
    }

    private function buatKelas(int $tingkat): Kelas
    {
        return $this->kelas[$tingkat] ??= Kelas::create([
            'tahun_angkatan' => 2000 + $tingkat,
            'tingkat' => $tingkat,
        ]);
    }

    public function test_halaman_input_nilai_menampilkan_empat_jenis_penilaian(): void
    {
        $response = $this->actingAs($this->guru)
            ->get(route('guru.nilai.index'));

        $response->assertOk();
        foreach (JenisPenilaian::cases() as $jenis) {
            $response->assertSee($jenis->label());
        }
    }

    public function test_guru_melihat_daftar_siswa_setelah_langkah_lengkap(): void
    {
        $siswa = Siswa::factory()->forKelas($this->buatKelas(3))->create();

        $response = $this->actingAs($this->guru)
            ->get(route('guru.nilai.index', [
                'jenis' => JenisPenilaian::TUGAS->value,
                'tanggal' => now()->toDateString(),
                'kelas' => '3',
                'mapel' => MataPelajaran::MATEMATIKA->value,
            ]));

        $response->assertOk();
        $response->assertSee($siswa->nama_siswa);
        $response->assertSee('name="nilai['.$siswa->id.']"', false);
    }

    public function test_tombol_back_tersedia_di_setiap_langkah(): void
    {
        $this->buatKelas(3);
        $tanggal = now()->toDateString();
        $url = route('guru.nilai.index');

        $this->actingAs($this->guru)
            ->get($url.'?jenis=tugas')
            ->assertOk()
            ->assertSee('Kembali: pilih Jenis Penilaian');

        $this->actingAs($this->guru)
            ->get($url.'?jenis=tugas&tanggal='.$tanggal)
            ->assertOk()
            ->assertSee('Kembali: pilih Tanggal');

        $this->actingAs($this->guru)
            ->get($url.'?jenis=tugas&tanggal='.$tanggal.'&kelas=3')
            ->assertOk()
            ->assertSee('Kembali: pilih Kelas');

        $this->actingAs($this->guru)
            ->get($url.'?jenis=tugas&tanggal='.$tanggal.'&kelas=3&mapel=Matematika')
            ->assertOk()
            ->assertSee('Kembali: pilih Mata Pelajaran')
            ->assertDontSee('Ganti mapel');
    }

    public function test_guru_dapat_menyimpan_nilai_sekaligus(): void
    {
        $siswa1 = Siswa::factory()->forKelas($this->buatKelas(3))->create();
        $siswa2 = Siswa::factory()->forKelas($this->buatKelas(3))->create();
        $tanggal = now()->toDateString();

        $response = $this->actingAs($this->guru)
            ->post(route('guru.nilai.store'), [
                'jenis_penilaian' => JenisPenilaian::UTS->value,
                'tanggal_penilaian' => $tanggal,
                'kelas' => '3',
                'mata_pelajaran' => MataPelajaran::MATEMATIKA->value,
                'nilai' => [
                    $siswa1->id => '85',
                    $siswa2->id => '',
                ],
            ]);

        $response->assertRedirect(route('guru.nilai.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('nilais', 1);
        $this->assertDatabaseHas('nilais', [
            'siswa_id' => $siswa1->id,
            'mata_pelajaran' => MataPelajaran::MATEMATIKA->value,
            'jenis_penilaian' => JenisPenilaian::UTS->value,
            'skor' => 85,
        ]);
        $this->assertSame(1, Nilai::whereDate('tanggal_penilaian', $tanggal)->count());
    }

    public function test_menyimpan_ulang_tidak_menambah_baris_baru(): void
    {
        $siswa = Siswa::factory()->forKelas($this->buatKelas(2))->create();
        $payload = [
            'jenis_penilaian' => JenisPenilaian::TUGAS->value,
            'tanggal_penilaian' => now()->toDateString(),
            'kelas' => '2',
            'mata_pelajaran' => MataPelajaran::IPA->value,
            'nilai' => [$siswa->id => '70'],
        ];

        $this->actingAs($this->guru)->post(route('guru.nilai.store'), $payload);
        $payload['nilai'] = [$siswa->id => '90'];
        $this->actingAs($this->guru)->post(route('guru.nilai.store'), $payload);

        $this->assertDatabaseCount('nilais', 1);
        $this->assertDatabaseHas('nilais', [
            'siswa_id' => $siswa->id,
            'skor' => 90,
        ]);
    }

    public function test_siswa_dari_kelas_lain_ditolak(): void
    {
        $this->buatKelas(1);
        $siswa = Siswa::factory()->forKelas($this->buatKelas(4))->create();

        $response = $this->actingAs($this->guru)
            ->post(route('guru.nilai.store'), [
                'jenis_penilaian' => JenisPenilaian::UAS->value,
                'tanggal_penilaian' => now()->toDateString(),
                'kelas' => '1',
                'mata_pelajaran' => MataPelajaran::AGAMA->value,
                'nilai' => [$siswa->id => '80'],
            ]);

        $response->assertSessionHasErrors('nilai');
        $this->assertDatabaseCount('nilais', 0);
    }

    public function test_tampilan_orang_tua_menampilkan_jumlah_penilaian(): void
    {
        $orangTua = User::factory()->orangTua()->create([
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::factory()->forKelas($this->buatKelas(3))->create([
            'orang_tua_id' => $orangTua->id,
        ]);
        Nilai::factory()->create(['siswa_id' => $siswa->id]);

        $this->actingAs($orangTua)
            ->get(route('orang-tua.dashboard'))
            ->assertOk()
            ->assertSee('Jumlah Penilaian');

        $this->actingAs($orangTua)
            ->get(route('orang-tua.nilai.index'))
            ->assertOk()
            ->assertSee('Jumlah Penilaian');

        $this->actingAs($orangTua)
            ->get(route('orang-tua.nilai.show', $siswa))
            ->assertOk()
            ->assertSee('Jenis')
            ->assertSee('Tanggal')
            ->assertDontSee('Rata-rata');
    }

    public function test_dashboard_guru_menampilkan_jumlah_penilaian(): void
    {
        $siswa = Siswa::factory()->forKelas($this->buatKelas(1))->create();
        Nilai::factory()->create(['siswa_id' => $siswa->id]);

        $this->actingAs($this->guru)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Penilaian tercatat')
            ->assertDontSee('Rata-rata');
    }

    public function test_orang_tua_tidak_dapat_mengakses_input_nilai(): void
    {
        $orangTua = User::factory()->orangTua()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($orangTua)
            ->get(route('guru.nilai.index'));

        $response->assertForbidden();
    }
}
