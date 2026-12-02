<?php

namespace Tests\Feature;

use App\Enums\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $wali;

    private User $guruKhusus;

    private User $orangTua;

    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['email_verified_at' => now()]);
        $this->wali = User::factory()->guru()->create(['email_verified_at' => now()]);
        $this->guruKhusus = User::factory()->guru()->create(['email_verified_at' => now()]);
        $this->orangTua = User::factory()->orangTua()->create(['email_verified_at' => now()]);

        $this->kelas = Kelas::create([
            'tahun_angkatan' => 2026,
            'tingkat' => 1,
            'wali_kelas_id' => $this->wali->id,
        ]);
    }

    /**
     * @param array<string, mixed> $tambahan
     *
     * @return array<string, mixed>
     */
    private function payload(array $tambahan = []): array
    {
        return array_merge([
            'kelas' => 1,
            'hari' => 'Senin',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:30',
            'mata_pelajaran' => MataPelajaran::MATEMATIKA->value,
        ], $tambahan);
    }

    public function test_admin_dapat_menambah_jadwal_dengan_wali_kelas_sebagai_pengajar_default(): void
    {
        $this->actingAs($this->admin)
            ->post(route('jadwal.store'), $this->payload())
            ->assertRedirect(route('jadwal.index', ['kelas' => 1]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('jadwal_pelajarans', [
            'kelas_id' => $this->kelas->id,
            'kelas' => '1',
            'guru_id' => null,
            'mata_pelajaran' => 'Matematika',
        ]);

        $this->actingAs($this->wali)
            ->get(route('jadwal.index', ['kelas' => 1]))
            ->assertOk()
            ->assertSee('Wali Kelas: '.$this->wali->name);
    }

    public function test_admin_dapat_memilih_pengajar_khusus(): void
    {
        $this->actingAs($this->admin)
            ->post(route('jadwal.store'), $this->payload([
                'mata_pelajaran' => MataPelajaran::AGAMA->value,
                'pengajar_id' => $this->guruKhusus->id,
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('jadwal_pelajarans', [
            'kelas_id' => $this->kelas->id,
            'guru_id' => $this->guruKhusus->id,
            'mata_pelajaran' => 'Agama',
        ]);

        $this->actingAs($this->admin)
            ->get(route('jadwal.index', ['kelas' => 1]))
            ->assertSee('Pengajar: '.$this->guruKhusus->name);
    }

    public function test_guru_dan_orang_tua_tidak_dapat_menambah_atau_menghapus_jadwal(): void
    {
        $jadwal = app(JadwalService::class)->store($this->payload());

        foreach ([$this->wali, $this->orangTua] as $user) {
            $this->actingAs($user)
                ->post(route('jadwal.store'), $this->payload())
                ->assertForbidden();

            $this->actingAs($user)
                ->delete(route('jadwal.destroy', $jadwal))
                ->assertForbidden();
        }

        $this->assertDatabaseCount('jadwal_pelajarans', 1);
    }

    public function test_admin_dapat_menghapus_jadwal(): void
    {
        $jadwal = app(JadwalService::class)->store($this->payload());

        $this->actingAs($this->admin)
            ->delete(route('jadwal.destroy', $jadwal))
            ->assertRedirect(route('jadwal.index', ['kelas' => 1]))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('jadwal_pelajarans', 0);
    }

    public function test_jam_selesai_harus_setelah_jam_mulai(): void
    {
        $this->actingAs($this->admin)
            ->post(route('jadwal.store'), $this->payload([
                'jam_mulai' => '09:00',
                'jam_selesai' => '08:00',
            ]))
            ->assertSessionHasErrors('jam_selesai');

        $this->assertDatabaseCount('jadwal_pelajarans', 0);
    }

    public function test_mata_pelajaran_harus_salah_satu_dari_sembilan_mapel_sd(): void
    {
        foreach (MataPelajaran::values() as $mapel) {
            $this->actingAs($this->admin)
                ->post(route('jadwal.store'), $this->payload(['mata_pelajaran' => $mapel]))
                ->assertSessionDoesntHaveErrors('mata_pelajaran');
        }

        $this->actingAs($this->admin)
            ->post(route('jadwal.store'), $this->payload(['mata_pelajaran' => 'Ilmu Hitam']))
            ->assertSessionHasErrors('mata_pelajaran');
    }

    public function test_jadwal_yang_tumpang_tidak_ditolak(): void
    {
        $service = app(JadwalService::class);

        $service->store($this->payload([
            'mata_pelajaran' => MataPelajaran::IPA->value,
        ]));

        $service->store($this->payload([
            'mata_pelajaran' => MataPelajaran::AGAMA->value,
            'pengajar_id' => $this->guruKhusus->id,
        ]));

        $this->assertDatabaseCount('jadwal_pelajarans', 2);
    }

    public function test_halaman_jadwal_menampilkan_angkatan_dan_form_hanya_untuk_admin(): void
    {
        $this->actingAs($this->wali)
            ->get(route('jadwal.index', ['kelas' => 1]))
            ->assertOk()
            ->assertSee('Angkatan 2026')
            ->assertDontSee('Tambah Jadwal Baru');

        $this->actingAs($this->admin)
            ->get(route('jadwal.index', ['kelas' => 1]))
            ->assertOk()
            ->assertSee('Angkatan 2026')
            ->assertSee('Tambah Jadwal Baru');

        $this->assertCount(9, MataPelajaran::cases());
    }

    public function test_jadwal_tersimpan_menggunakan_kelas_id_bukan_hanya_string(): void
    {
        $jadwal = app(JadwalService::class)->store($this->payload());

        $this->assertInstanceOf(JadwalPelajaran::class, $jadwal);
        $this->assertSame($this->kelas->id, $jadwal->kelas_id);
        $this->assertSame('1', $jadwal->kelas);
    }
}
