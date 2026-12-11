<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Services\PresensiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresensiController extends Controller
{
    public function __construct(
        private readonly PresensiService $presensiService,
    ) {}

    public function index(Request $request): View
    {
        $data = $this->presensiService->getSiswaByOrangTua($request->user());

        return view('orang-tua.presensi.index', compact('data'));
    }

    public function show(Request $request, Siswa $siswa): View
    {
        if ($siswa->orang_tua_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }

        $presensi = $this->presensiService->getBySiswa($siswa);

        $rekap = [
            'hadir' => $presensi->where('status', 'hadir')->count(),
            'izin' => $presensi->where('status', 'izin')->count(),
            'sakit' => $presensi->where('status', 'sakit')->count(),
            'alpha' => $presensi->where('status', 'alpha')->count(),
        ];

        return view('orang-tua.presensi.show', compact('siswa', 'presensi', 'rekap'));
    }
}
