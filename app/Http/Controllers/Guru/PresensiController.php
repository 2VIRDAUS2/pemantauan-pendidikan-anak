<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PresensiController extends Controller
{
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

        $tanggal = $request->get('tanggal', now()->toDateString());

        $siswas = $angkatan !== null
            ? Siswa::where('kelas_id', $angkatan->id)
                ->with(['presensis' => fn ($query) => $query->whereDate('tanggal', $tanggal)])
                ->orderBy('nama_siswa')
                ->get()
            : collect();

        return view('guru.presensi.index', compact(
            'kelasList',
            'selectedKelas',
            'angkatan',
            'tanggal',
            'siswas'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'kelas' => ['required', 'integer', Rule::exists('kelas', 'tingkat')
                ->where(fn ($query) => $query->where('status', 'aktif'))],
            'presensi' => ['required', 'array', 'min:1'],
            'presensi.*.status' => ['required', 'in:hadir,izin,sakit,alpha'],
        ]);

        $angkatan = Kelas::aktif()->where('tingkat', $request->integer('kelas'))->firstOrFail();

        $siswaIds = array_keys($request->input('presensi'));
        $jumlahSiswaValid = Siswa::whereIn('id', $siswaIds)
            ->where('kelas_id', $angkatan->id)
            ->count();

        if ($jumlahSiswaValid !== count($siswaIds)) {
            return back()
                ->withErrors(['presensi' => 'Siswa harus sesuai dengan angkatan yang dipilih.'])
                ->withInput();
        }

        foreach ($request->input('presensi') as $siswaId => $data) {
            $siswa = Siswa::whereKey($siswaId)
                ->where('kelas_id', $angkatan->id)
                ->firstOrFail();

            $siswa->presensis()->updateOrCreate(
                ['tanggal' => $request->input('tanggal')],
                ['status' => $data['status']]
            );
        }

        return redirect()
            ->route('guru.presensi.index', [
                'kelas' => $angkatan->tingkat,
                'tanggal' => $request->input('tanggal'),
            ])
            ->with('success', 'Presensi berhasil disimpan.');
    }
}
