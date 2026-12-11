@extends('layouts.app')

@section('title', 'Nilai Anak')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Nilai Anak</h1>
        <p class="text-sm text-gray-500 mt-1">Pilih anak untuk melihat daftar penilaiannya.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($data as $siswa)
            @php
                $jumlahNilai = $siswa->nilais->count();
                $terakhir = $siswa->nilais->sortByDesc('tanggal_penilaian')->first();
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 via-blue-600 to-indigo-600 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center text-white text-xl">🎓</div>
                        <div>
                            <h2 class="text-lg font-bold text-white">{{ $siswa->nama_siswa }}</h2>
                            <p class="text-blue-100 text-sm">Kelas {{ $siswa->kelas }} &bull; NISN: {{ $siswa->nisn }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah Penilaian</p>
                            <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $jumlahNilai }}</p>
                        </div>
                        <a href="{{ route('orang-tua.nilai.show', $siswa->id) }}"
                           class="px-4 py-2 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                            Lihat Nilai
                        </a>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">
                        @if($terakhir)
                            Terakhir: {{ $terakhir->jenis_penilaian?->label() ?? '-' }} &middot;
                            {{ $terakhir->mata_pelajaran }} &middot;
                            {{ $terakhir->tanggal_penilaian?->translatedFormat('d M Y') ?? '-' }}
                        @else
                            Belum ada penilaian tercatat
                        @endif
                    </p>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <span class="text-5xl">📭</span>
                <h3 class="text-lg font-bold text-gray-600 mt-4">Belum Ada Data Anak</h3>
                <p class="text-sm text-gray-400 mt-1">Hubungi administrator untuk menambahkan data anak.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
