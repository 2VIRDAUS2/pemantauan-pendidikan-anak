<?php

namespace App\Http\Controllers;

use App\Enums\MataPelajaran;
use App\Enums\Role;
use App\Http\Requests\StoreJadwalRequest;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function __construct(
        private readonly JadwalService $jadwalService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $anakPerKelas = collect();

        if ($user->isOrangTua()) {
            // Orang Tua hanya melihat angkatan milik anaknya, termasuk yang sudah
            // lulus (arsip). Urutan: kelas aktif lebih dulu, lalu arsip.
            $siswas = $user->siswas()->whereNotNull('kelas_id')->get(['nama_siswa', 'kelas_id']);
            $kelasIds = $siswas->pluck('kelas_id')->unique();
            $anakPerKelas = $siswas->groupBy('kelas_id')->map(
                fn ($items) => $items->pluck('nama_siswa')->implode(', ')
            );

            $kelasList = Kelas::whereIn('id', $kelasIds)
                ->orderBy('status')
                ->orderBy('tingkat')
                ->get();
        } else {
            $kelasList = Kelas::aktif()->orderBy('tingkat')->get();
        }

        $selectedKelas = $request->query('kelas');
        $angkatan = $kelasList->first(
            fn (Kelas $item): bool => (string) $item->tingkat === (string) $selectedKelas
        ) ?? $kelasList->first();
        $selectedKelas = (string) ($angkatan?->tingkat ?? '');

        $jadwals = $this->jadwalService->getByKelas($angkatan);
        $hariList = $this->jadwalService->getHariList();
        $mapelList = MataPelajaran::values();
        $guruList = User::where('role', Role::GURU)->orderBy('name')->pluck('name', 'id');

        return view('shared.jadwal.index', compact(
            'kelasList',
            'selectedKelas',
            'angkatan',
            'jadwals',
            'hariList',
            'mapelList',
            'guruList',
            'anakPerKelas'
        ));
    }

    public function store(StoreJadwalRequest $request): RedirectResponse
    {
        $jadwal = $this->jadwalService->store($request->validated());

        // Gunakan tingkat dari angkatan (bukan string legacy) agar redirect tetap
        // benar setelah angkatan naik kelas.
        $tingkat = $jadwal->angkatan?->tingkat ?? $jadwal->kelas;

        return redirect()
            ->route('jadwal.index', ['kelas' => $tingkat])
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function destroy(JadwalPelajaran $jadwal): RedirectResponse
    {
        $tingkat = $jadwal->angkatan?->tingkat ?? $jadwal->kelas;
        $this->jadwalService->delete($jadwal);

        return redirect()
            ->route('jadwal.index', ['kelas' => $tingkat])
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}
