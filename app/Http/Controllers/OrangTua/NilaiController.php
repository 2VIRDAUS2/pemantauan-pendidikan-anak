<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Services\NilaiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(
        private readonly NilaiService $nilaiService,
    ) {}

    public function index(Request $request): View
    {
        $data = $this->nilaiService->getByOrangTua($request->user());

        return view('orang-tua.nilai.index', compact('data'));
    }

    public function show(Request $request, Siswa $siswa): View
    {
        $this->authorizeSiswaAccess($request->user(), $siswa);

        $semuaNilai = $this->nilaiService->getBySiswa($siswa);
        $mapelList = $semuaNilai->pluck('mata_pelajaran')->unique()->sort()->values();
        $selectedMapel = (string) $request->query('mapel', '');

        $nilai = $selectedMapel !== ''
            ? $semuaNilai->where('mata_pelajaran', $selectedMapel)->values()
            : $semuaNilai;

        return view('orang-tua.nilai.show', compact(
            'siswa',
            'nilai',
            'semuaNilai',
            'mapelList',
            'selectedMapel'
        ));
    }

    private function authorizeSiswaAccess($user, Siswa $siswa): void
    {
        if ($siswa->orang_tua_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }
    }
}
