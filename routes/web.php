<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\PresensiController;
use App\Http\Controllers\Guru\VerifikasiIzinController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\OrangTua\DashboardController as OrangTuaDashboardController;
use App\Http\Controllers\OrangTua\NilaiController as OrangTuaNilaiController;
use App\Http\Controllers\OrangTua\PengajuanIzinController;
use App\Http\Controllers\OrangTua\PresensiController as OrangTuaPresensiController;
use App\Http\Controllers\PengumumanController;
use App\Models\PengajuanIzin;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// --- Public ---
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- Authenticated ---
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return $user->isGuru()
            ? redirect()->route('guru.dashboard')
            : redirect()->route('orang-tua.dashboard');
    })->name('dashboard');

    Route::get('/bukti-izin/{pengajuanIzin}', function (PengajuanIzin $pengajuanIzin) {
        $user = auth()->user();
        $siswa = $pengajuanIzin->siswa;

        if ($user->isGuru() || $user->isAdmin()) {
            // Guru dan Admin dapat memeriksa bukti saat verifikasi.
        } elseif ($user->isOrangTua() && $siswa->orang_tua_id === $user->id) {
            // Orang Tua hanya dapat membuka bukti milik anaknya sendiri.
        } else {
            abort(403, 'Anda tidak memiliki akses ke berkas ini.');
        }

        return response(base64_decode($pengajuanIzin->file_bukti_data), 200, [
            'Content-Type' => $pengajuanIzin->file_bukti_mime,
            'Content-Disposition' => 'inline; filename="'.$pengajuanIzin->file_bukti_nama.'"',
        ]);
    })->name('bukti-izin.show');

    // --- Admin (superuser) ---
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
        Route::get('/kelas/{kelas}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::patch('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');
        Route::post('/kelas/naik-kelas-serentak', [KelasController::class, 'naikKelasSerentak'])->name('kelas.naik-kelas-serentak');
        Route::post('/kelas/{kelas}/tandai-lulus', [KelasController::class, 'tandaiLulus'])->name('kelas.tandai-lulus');

        Route::get('/kelas/{kelas}/siswa/create', [AdminSiswaController::class, 'create'])->name('siswa.create');
        Route::post('/kelas/{kelas}/siswa', [AdminSiswaController::class, 'store'])->name('siswa.store');
        Route::get('/kelas/{kelas}/siswa/{siswa}/edit', [AdminSiswaController::class, 'edit'])->name('siswa.edit');
        Route::patch('/kelas/{kelas}/siswa/{siswa}', [AdminSiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/kelas/{kelas}/siswa/{siswa}', [AdminSiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/guru/create', [AdminGuruController::class, 'create'])->name('guru.create');
        Route::post('/guru', [AdminGuruController::class, 'store'])->name('guru.store');
        Route::get('/guru/{guru}/edit', [AdminGuruController::class, 'edit'])->name('guru.edit');
        Route::patch('/guru/{guru}', [AdminGuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{guru}', [AdminGuruController::class, 'destroy'])->name('guru.destroy');
    });

    // --- Legacy Anak CRUD ---
    Route::get('/profil', [AnakController::class, 'ProfilAnak'])->name('profil.anak');
    Route::get('/tambah_anak', [AnakController::class, 'TampilForm'])->name('tambah.anak');
    Route::post('/simpan_anak', [AnakController::class, 'SimpanAnak'])->name('simpan.anak');
    Route::get('/hapus_anak/{id}', [AnakController::class, 'HapusAnak'])->name('hapus.anak');
    Route::get('/edit_anak/{id}', [AnakController::class, 'TampilFormEdit'])->name('edit.anak');
    Route::post('/update_anak/{id}', [AnakController::class, 'UpdateAnak'])->name('update.anak');

    // --- Guru ---
    Route::prefix('guru')->name('guru.')->middleware('role:guru')->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
        Route::get('/verifikasi-izin', [VerifikasiIzinController::class, 'index'])->name('verifikasi-izin.index');
        Route::patch('/verifikasi-izin/{pengajuanIzin}', [VerifikasiIzinController::class, 'update'])->name('verifikasi-izin.update');
        Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');

        // Absensi
        Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
        Route::post('/presensi', [PresensiController::class, 'update'])->name('presensi.update');
    });

    // --- Orang Tua ---
    Route::prefix('orang-tua')->name('orang-tua.')->middleware('role:orang_tua')->group(function () {
        Route::get('/dashboard', [OrangTuaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengajuan-izin', [PengajuanIzinController::class, 'index'])->name('pengajuan-izin.index');
        Route::get('/pengajuan-izin/create', [PengajuanIzinController::class, 'create'])->name('pengajuan-izin.create');
        Route::post('/pengajuan-izin', [PengajuanIzinController::class, 'store'])->name('pengajuan-izin.store');
        Route::get('/nilai', [OrangTuaNilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/{siswa}', [OrangTuaNilaiController::class, 'show'])->name('nilai.show');
        Route::get('/presensi', [OrangTuaPresensiController::class, 'index'])->name('presensi.index');
        Route::get('/presensi/{siswa}', [OrangTuaPresensiController::class, 'show'])->name('presensi.show');
    });

    // --- Shared ---
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->middleware('role:admin')->name('jadwal.store');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->middleware('role:admin')->name('jadwal.destroy');

    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->middleware('role:guru')->name('pengumuman.store');
    Route::patch('/pengumuman/{pengumuman}/toggle', [PengumumanController::class, 'toggleStatus'])->middleware('role:guru')->name('pengumuman.toggle');
});
