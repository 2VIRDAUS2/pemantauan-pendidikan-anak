<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Models\Kelas;
use App\Models\User;
use App\Services\KelasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct(
        private readonly KelasService $kelasService,
    ) {}

    public function index(): View
    {
        $kelasList = Kelas::withCount('siswas')
            ->orderByDesc('tahun_angkatan')
            ->get();

        $guruList = User::where('role', Role::GURU)
            ->orderBy('name')
            ->get();

        return view('admin.kelas.index', compact('kelasList', 'guruList'));
    }

    public function create(): View
    {
        $guruList = $this->guruList();

        return view('admin.kelas.create', compact('guruList'));
    }

    public function store(StoreKelasRequest $request): RedirectResponse
    {
        $kelas = $this->kelasService->create($request->validated());

        return redirect()
            ->route('admin.kelas.show', $kelas)
            ->with('success', "Angkatan {$kelas->tahun_angkatan} berhasil ditambahkan.");
    }

    public function show(Kelas $kelas): View
    {
        $kelas->load([
            'waliKelas',
            'siswas' => fn ($query) => $query->with('orangTua')->orderBy('nama_siswa'),
        ]);

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas): View
    {
        $guruList = $this->guruList();

        return view('admin.kelas.edit', compact('kelas', 'guruList'));
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $this->kelasService->update($kelas, $request->validated());

        return redirect()
            ->route('admin.kelas.show', $kelas)
            ->with('success', 'Data angkatan berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if (! $this->kelasService->delete($kelas)) {
            return back()->with('error', 'Angkatan masih berisi siswa. Pindahkan atau hapus siswanya terlebih dahulu.');
        }

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Angkatan {$kelas->tahun_angkatan} berhasil dihapus.");
    }

    public function naikKelasSerentak(): RedirectResponse
    {
        $hasil = $this->kelasService->naikKelasSerentak();

        if ($hasil['naik'] === 0 && $hasil['lulus'] === 0) {
            return back()->with('error', 'Belum ada angkatan aktif untuk dinaikkan.');
        }

        $pesan = "Naik kelas serentak selesai: {$hasil['naik']} angkatan naik kelas";

        if ($hasil['lulus'] > 0) {
            $pesan .= " dan {$hasil['lulus']} angkatan dinyatakan lulus";
        }

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', $pesan.'.');
    }

    public function tandaiLulus(Kelas $kelas): RedirectResponse
    {
        if ($this->kelasService->tandaiLulus($kelas) === null) {
            return back()->with('error', "Angkatan {$kelas->tahun_angkatan} sudah berstatus lulus.");
        }

        return back()->with('success', "Angkatan {$kelas->tahun_angkatan} dinyatakan lulus.");
    }

    /**
     * @return \Illuminate\Support\Collection<int, string>
     */
    private function guruList()
    {
        return User::where('role', Role::GURU)
            ->orderBy('name')
            ->pluck('name', 'id');
    }
}
