<?php

namespace App\Http\Controllers\Guru;

use App\Enums\JenisPenilaian;
use App\Enums\MataPelajaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNilaiRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\NilaiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(
        private readonly NilaiService $nilaiService,
    ) {}

    public function index(Request $request): View
    {
        $jenisList = JenisPenilaian::cases();
        $mapelList = MataPelajaran::values();
        $kelasList = Kelas::aktif()->orderBy('tingkat')->get();

        $jenis = $request->query('jenis');
        $tanggal = $request->query('tanggal');
        $kelas = $request->query('kelas');
        $mapel = $request->query('mapel');

        $jenisValid = is_string($jenis) && JenisPenilaian::tryFrom($jenis) !== null;
        $jenisLabel = $jenisValid ? JenisPenilaian::from($jenis)->label() : null;
        $tanggalValid = $this->isValidTanggal($tanggal);
        $angkatan = $kelasList->first(
            fn (Kelas $item): bool => (string) $item->tingkat === (string) $kelas
        );
        $kelasValid = $angkatan !== null;
        $mapelValid = is_string($mapel) && in_array($mapel, $mapelList, true);

        $step = 1;
        if ($jenisValid) {
            $step = 2;
        }
        if ($step === 2 && $tanggalValid) {
            $step = 3;
        }
        if ($step === 3 && $kelasValid) {
            $step = 4;
        }
        if ($step === 4 && $mapelValid) {
            $step = 5;
        }

        $siswas = collect();
        $nilaiExisting = collect();

        if ($step === 5) {
            $siswas = Siswa::where('kelas_id', $angkatan->id)
                ->orderBy('nama_siswa')
                ->get();
            $nilaiExisting = $this->nilaiService->getByPenilaian($jenis, $tanggal, $mapel, $siswas);
        }

        $recentNilai = $this->nilaiService->getRecent();
        [$backLabel, $backParams] = $this->backNavigation($step, $jenis, $tanggal, $kelas);

        return view('guru.nilai.index', compact(
            'jenisList',
            'mapelList',
            'kelasList',
            'step',
            'jenis',
            'jenisLabel',
            'tanggal',
            'kelas',
            'angkatan',
            'mapel',
            'siswas',
            'nilaiExisting',
            'recentNilai',
            'backLabel',
            'backParams'
        ));
    }

    public function store(StoreNilaiRequest $request): RedirectResponse
    {
        $tersimpan = $this->nilaiService->storeBatch($request->validated());

        return redirect()
            ->route('guru.nilai.index')
            ->with('success', "{$tersimpan} nilai berhasil disimpan.");
    }

    /**
     * @return array{0: string|null, 1: array<string, mixed>|null}
     */
    private function backNavigation(int $step, mixed $jenis, mixed $tanggal, mixed $kelas): array
    {
        return match ($step) {
            2 => ['Jenis Penilaian', []],
            3 => ['Tanggal', ['jenis' => $jenis]],
            4 => ['Kelas', ['jenis' => $jenis, 'tanggal' => $tanggal]],
            5 => ['Mata Pelajaran', ['jenis' => $jenis, 'tanggal' => $tanggal, 'kelas' => $kelas]],
            default => [null, null],
        };
    }

    private function isValidTanggal(mixed $tanggal): bool
    {
        if (! is_string($tanggal) || ! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal, $bagian)) {
            return false;
        }

        return checkdate((int) $bagian[2], (int) $bagian[3], (int) $bagian[1]);
    }
}
