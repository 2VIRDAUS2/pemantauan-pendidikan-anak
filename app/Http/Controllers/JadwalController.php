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
        $kelasList = Kelas::aktif()->orderBy('tingkat')->get();

        $selectedKelas = $request->query('kelas');
        if (! $kelasList->contains(fn (Kelas $item): bool => (string) $item->tingkat === (string) $selectedKelas)) {
            $selectedKelas = (string) ($kelasList->first()?->tingkat ?? '');
        }

        $angkatan = $kelasList->first(
            fn (Kelas $item): bool => (string) $item->tingkat === (string) $selectedKelas
        );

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
            'guruList'
        ));
    }

    public function store(StoreJadwalRequest $request): RedirectResponse
    {
        $jadwal = $this->jadwalService->store($request->validated());

        return redirect()
            ->route('jadwal.index', ['kelas' => $jadwal->kelas])
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function destroy(JadwalPelajaran $jadwal): RedirectResponse
    {
        $kelas = $jadwal->kelas;
        $this->jadwalService->delete($jadwal);

        return redirect()
            ->route('jadwal.index', ['kelas' => $kelas])
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}
