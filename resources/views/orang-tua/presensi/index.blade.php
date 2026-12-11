@extends('layouts.app')

@section('title', 'Presensi Anak')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Presensi Anak</h1>
        <p class="text-sm text-gray-500 mt-1">Pilih anak untuk melihat riwayat kehadirannya.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($data as $siswa)
            @php
                $rekap = [
                    'hadir' => $siswa->presensis->where('status', 'hadir')->count(),
                    'izin' => $siswa->presensis->where('status', 'izin')->count(),
                    'sakit' => $siswa->presensis->where('status', 'sakit')->count(),
                    'alpha' => $siswa->presensis->where('status', 'alpha')->count(),
                ];
                $total = $siswa->presensis->count();
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 via-purple-600 to-pink-600 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center text-white text-xl">📅</div>
                        <div>
                            <h2 class="text-lg font-bold text-white">{{ $siswa->nama_siswa }}</h2>
                            <p class="text-purple-100 text-sm">Kelas {{ $siswa->kelas }} &bull; NISN: {{ $siswa->nisn }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-4 gap-2 text-center">
                        <div class="rounded-lg bg-emerald-50 border border-emerald-100 py-2">
                            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Hadir</p>
                            <p class="text-lg font-extrabold text-emerald-600">{{ $rekap['hadir'] }}</p>
                        </div>
                        <div class="rounded-lg bg-yellow-50 border border-yellow-100 py-2">
                            <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider">Izin</p>
                            <p class="text-lg font-extrabold text-yellow-600">{{ $rekap['izin'] }}</p>
                        </div>
                        <div class="rounded-lg bg-blue-50 border border-blue-100 py-2">
                            <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider">Sakit</p>
                            <p class="text-lg font-extrabold text-blue-600">{{ $rekap['sakit'] }}</p>
                        </div>
                        <div class="rounded-lg bg-red-50 border border-red-100 py-2">
                            <p class="text-[10px] font-bold text-red-400 uppercase tracking-wider">Alpha</p>
                            <p class="text-lg font-extrabold text-red-500">{{ $rekap['alpha'] }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">{{ $total }} hari tercatat</p>
                        <a href="{{ route('orang-tua.presensi.show', $siswa->id) }}"
                           class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white text-sm font-semibold rounded-xl transition-colors">
                            Lihat Presensi
                        </a>
                    </div>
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
