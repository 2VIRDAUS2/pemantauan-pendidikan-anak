<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\SiswaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function __construct(
        private readonly SiswaService $siswaService,
    ) {}

    public function create(Kelas $kelas): View
    {
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(StoreSiswaRequest $request, Kelas $kelas): RedirectResponse
    {
        $siswa = $this->siswaService->createForKelas($kelas, $request->validated());

        return redirect()
            ->route('admin.kelas.show', $kelas)
            ->with('success', "Siswa {$siswa->nama_siswa} beserta akun orang tuanya berhasil ditambahkan.");
    }

    public function edit(Kelas $kelas, Siswa $siswa): View
    {
        $this->ensureSiswaInKelas($kelas, $siswa);
        $siswa->load('orangTua');

        return view('admin.siswa.edit', compact('kelas', 'siswa'));
    }

    public function update(UpdateSiswaRequest $request, Kelas $kelas, Siswa $siswa): RedirectResponse
    {
        $this->ensureSiswaInKelas($kelas, $siswa);
        $this->siswaService->update($siswa, $request->validated());

        return redirect()
            ->route('admin.kelas.show', $kelas)
            ->with('success', 'Data siswa dan orang tua berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas, Siswa $siswa): RedirectResponse
    {
        $this->ensureSiswaInKelas($kelas, $siswa);
        $this->siswaService->delete($siswa);

        return redirect()
            ->route('admin.kelas.show', $kelas)
            ->with('success', "Siswa {$siswa->nama_siswa} dan akun orang tuanya berhasil dihapus.");
    }

    private function ensureSiswaInKelas(Kelas $kelas, Siswa $siswa): void
    {
        abort_unless($siswa->kelas_id === $kelas->id, 404);
    }
}
