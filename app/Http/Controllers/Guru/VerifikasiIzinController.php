<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiIzinRequest;
use App\Models\Kelas;
use App\Models\PengajuanIzin;
use App\Services\PengajuanIzinService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiIzinController extends Controller
{
    public function __construct(
        private readonly PengajuanIzinService $izinService,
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

        $data = $this->izinService->getPendingVerifications($angkatan);

        return view('guru.verifikasi-izin.index', compact(
            'kelasList',
            'selectedKelas',
            'angkatan',
            'data'
        ));
    }

    public function update(
        VerifikasiIzinRequest $request,
        PengajuanIzin $pengajuanIzin
    ): RedirectResponse {
        $status = $request->input('status');

        if ($status === 'approved') {
            $this->izinService->approve($pengajuanIzin, $request->user());
        } else {
            $this->izinService->reject($pengajuanIzin, $request->user());
        }

        return redirect()
            ->route('guru.verifikasi-izin.index')
            ->with('success', 'Status pengajuan izin berhasil diperbarui.');
    }
}
