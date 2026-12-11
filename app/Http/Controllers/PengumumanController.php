<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Services\PengumumanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function __construct(
        private readonly PengumumanService $pengumumanService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $kelasList = collect();

        if ($user->isGuru() || $user->isAdmin()) {
            // Guru dan Admin dapat mengelola seluruh pengumuman.
            $data = $this->pengumumanService->getAll();
            $kelasList = Kelas::aktif()->orderBy('tingkat')->get();
        } else {
            $kelas = $user->siswas->first()?->kelas;
            $data = $this->pengumumanService->getAktif($kelas);
        }

        return view('shared.pengumuman.index', compact('data', 'kelasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $targetKelas = Kelas::aktif()
            ->orderBy('tingkat')
            ->pluck('tingkat')
            ->map(fn ($tingkat): string => (string) $tingkat)
            ->all();

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'isi' => 'required|string|max:2000',
            'target_kelas' => ['nullable', 'string', 'max:10', Rule::in($targetKelas)],
        ]);

        $this->pengumumanService->store($validated, $request->user());

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function toggleStatus(Pengumuman $pengumuman): RedirectResponse
    {
        $this->pengumumanService->toggleStatus($pengumuman);

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Status pengumuman berhasil diubah.');
    }
}
