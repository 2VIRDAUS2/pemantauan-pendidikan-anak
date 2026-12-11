@extends('layouts.app')

@section('title', 'Nilai - ' . $siswa->nama_siswa)

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('orang-tua.nilai.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 font-medium transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-blue-500/30">🎓</div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $siswa->nama_siswa }}</h1>
                <p class="text-sm text-gray-500">Kelas {{ $siswa->kelas }} &bull; NISN: {{ $siswa->nisn }}</p>
            </div>
        </div>
    </div>

    @php
        $jumlahNilai = $semuaNilai->count();
        $totalMapel = $semuaNilai->pluck('mata_pelajaran')->unique()->count();
    @endphp

    <div class="grid grid-cols-2 gap-3">
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 text-center">
            <p class="text-xs font-bold text-blue-500 uppercase tracking-wider">Total Mapel</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $totalMapel }}</p>
        </div>
        <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100 text-center">
            <p class="text-xs font-bold text-indigo-400 uppercase tracking-wider">Jumlah Penilaian</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $jumlahNilai }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-base font-bold text-gray-900">Daftar Nilai</h2>
            @if($mapelList->count() > 1)
            <form method="GET" action="{{ route('orang-tua.nilai.show', $siswa) }}" class="flex items-center gap-2">
                <label for="mapel" class="text-sm text-gray-500">Mapel</label>
                <select name="mapel" id="mapel" onchange="this.form.submit()"
                    class="rounded-lg border-gray-200 border bg-gray-50 px-3 py-1.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel }}" @selected($selectedMapel === $mapel)>{{ $mapel }}</option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($nilai as $item)
                        @php
                            $skor = $item->skor;
                            $sc = $skor > 75 ? 'text-emerald-600 bg-emerald-50' : ($skor > 60 ? 'text-yellow-600 bg-yellow-50' : 'text-red-500 bg-red-50');
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-3 text-gray-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-700">{{ $item->mata_pelajaran }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $item->jenis_penilaian?->label() ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $item->tanggal_penilaian?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-right"><span class="inline-flex px-3 py-1 rounded-lg text-sm font-bold {{ $sc }}">{{ $skor }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <span class="text-3xl">📭</span>
                                <p class="text-sm text-gray-400 mt-2 font-medium">Belum ada data nilai</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
