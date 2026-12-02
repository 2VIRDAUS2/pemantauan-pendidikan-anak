<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminGuruTest extends TestCase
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

    public function test_admin_dapat_melihat_card_akun_guru_di_halaman_kelas(): void
    {
        $guru = User::factory()->guru()->create(['name' => 'Guru Contoh']);

        $this->actingAs($this->admin)
            ->get(route('admin.kelas.index'))
            ->assertOk()
            ->assertSee('Akun Guru')
            ->assertSee('Guru Contoh')
            ->assertSee($guru->email);
    }

    public function test_admin_dapat_menambah_akun_guru(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.guru.store'), [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.kelas.index'));
        $response->assertSessionHas('success');

        $guru = User::where('email', 'guru.baru@example.com')->first();
        $this->assertNotNull($guru);
        $this->assertSame(Role::GURU, $guru->role);
        $this->assertSame('Guru Baru', $guru->name);
        $this->assertTrue(Hash::check('password123', $guru->password));
        $this->assertNotNull($guru->email_verified_at);
    }

    public function test_email_guru_harus_unik_saat_tambah(): void
    {
        User::factory()->guru()->create(['email' => 'sama@example.com']);
        $jumlahSebelum = User::count();

        $this->actingAs($this->admin)->post(route('admin.guru.store'), [
            'name' => 'Guru Duplikat',
            'email' => 'sama@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertSame($jumlahSebelum, User::count());
    }

    public function test_password_guru_wajib_konfirmasi_saat_tambah(): void
    {
        $this->actingAs($this->admin)->post(route('admin.guru.store'), [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_admin_dapat_mengedit_akun_guru_tanpa_mengubah_password(): void
    {
        $guru = User::factory()->guru()->create([
            'name' => 'Guru Lama',
            'email' => 'lama@example.com',
            'password' => Hash::make('password-lama'),
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.guru.update', $guru), [
            'name' => 'Guru Diperbarui',
            'email' => 'baru@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.kelas.index'));
        $response->assertSessionHas('success');

        $guru->refresh();
        $this->assertSame('Guru Diperbarui', $guru->name);
        $this->assertSame('baru@example.com', $guru->email);
        $this->assertTrue(Hash::check('password-lama', $guru->password));
    }

    public function test_admin_dapat_mengubah_password_guru(): void
    {
        $guru = User::factory()->guru()->create();

        $this->actingAs($this->admin)->patch(route('admin.guru.update', $guru), [
            'name' => $guru->name,
            'email' => $guru->email,
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('admin.kelas.index'));

        $this->assertTrue(Hash::check('password-baru', $guru->fresh()->password));
    }

    public function test_email_guru_harus_unik_saat_edit_kecuali_milik_sendiri(): void
    {
        $guru = User::factory()->guru()->create(['email' => 'guru@example.com']);
        User::factory()->guru()->create(['email' => 'dipakai@example.com']);

        $this->actingAs($this->admin)->patch(route('admin.guru.update', $guru), [
            'name' => $guru->name,
            'email' => 'dipakai@example.com',
        ])->assertSessionHasErrors('email');

        $this->actingAs($this->admin)->patch(route('admin.guru.update', $guru), [
            'name' => $guru->name,
            'email' => 'guru@example.com',
        ])->assertRedirect(route('admin.kelas.index'));
    }

    public function test_hapus_guru_mengosongkan_wali_kelas_dan_pengajar_jadwal(): void
    {
        $guru = User::factory()->guru()->create(['name' => 'Guru Hapus']);
        $kelas = Kelas::create([
            'tahun_angkatan' => 2026,
            'tingkat' => 1,
            'wali_kelas_id' => $guru->id,
        ]);
        $jadwal = JadwalPelajaran::create([
            'kelas' => '1',
            'kelas_id' => $kelas->id,
            'hari' => 'Senin',
            'jam_mulai' => '07:00',
            'jam_selesai' => '07:35',
            'mata_pelajaran' => 'Matematika',
            'guru_id' => $guru->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.guru.destroy', $guru));

        $response->assertRedirect(route('admin.kelas.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $guru->id]);
        $this->assertNull($kelas->fresh()->wali_kelas_id);
        $this->assertNull($jadwal->fresh()->guru_id);
    }

    public function test_admin_dapat_membuka_form_tambah_dan_edit_guru(): void
    {
        $guru = User::factory()->guru()->create();

        $this->actingAs($this->admin)
            ->get(route('admin.guru.create'))
            ->assertOk()
            ->assertSee('Tambah Akun Guru');

        $this->actingAs($this->admin)
            ->get(route('admin.guru.edit', $guru))
            ->assertOk()
            ->assertSee($guru->email);
    }

    public function test_non_admin_tidak_dapat_mengelola_akun_guru(): void
    {
        $guru = User::factory()->guru()->create(['email_verified_at' => now()]);
        $target = User::factory()->guru()->create();

        $this->actingAs($guru)->get(route('admin.guru.create'))->assertForbidden();
        $this->actingAs($guru)->post(route('admin.guru.store'), [])->assertForbidden();
        $this->actingAs($guru)->get(route('admin.guru.edit', $target))->assertForbidden();
        $this->actingAs($guru)->patch(route('admin.guru.update', $target), [])->assertForbidden();
        $this->actingAs($guru)->delete(route('admin.guru.destroy', $target))->assertForbidden();
    }

    public function test_admin_tidak_dapat_mengelola_user_bukan_guru_melalui_route_guru(): void
    {
        $orangTua = User::factory()->orangTua()->create();

        $this->actingAs($this->admin)->get(route('admin.guru.edit', $orangTua))->assertNotFound();
        $this->actingAs($this->admin)->patch(route('admin.guru.update', $orangTua), [
            'name' => 'X',
            'email' => 'x@example.com',
        ])->assertNotFound();
        $this->actingAs($this->admin)->delete(route('admin.guru.destroy', $orangTua))->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $orangTua->id]);
    }
}
