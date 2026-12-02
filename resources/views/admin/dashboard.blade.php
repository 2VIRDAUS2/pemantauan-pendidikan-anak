@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
        <p class="text-gray-500 mt-1">Kelola angkatan, siswa, dan seluruh data sekolah.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Angkatan</p>
            <p class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $stats['angkatan'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Tahun angkatan terdaftar</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Siswa</p>
            <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $stats['siswa'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Total siswa aktif</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Guru</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $stats['guru'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Akun guru</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Orang Tua</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['orang_tua'] }}</p>
            <p class="text-xs text-gray-400 mt-1">Akun orang tua</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Daftar Angkatan</h2>
                <p class="text-xs text-gray-400 mt-1">Kelas di sini berarti satu angkatan beserta seluruh siswanya.</p>
            </div>
            <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                Lihat Angkatan
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($kelasList->isNotEmpty())
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-4 py-3">Angkatan</th>
                        <th class="px-4 py-3">Tingkat Kelas</th>
                        <th class="px-4 py-3 text-right">Jumlah Siswa</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kelasList as $kelas)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            {{ $kelas->nama }}
                            @if($kelas->isLulus())
                                <span class="ml-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase">Lulus</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-lg {{ $kelas->isLulus() ? 'bg-emerald-50 text-emerald-700' : 'bg-indigo-50 text-indigo-700' }} text-xs font-bold">
                                {{ $kelas->isLulus() ? 'Selesai' : 'Kelas '.$kelas->tingkat }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-gray-600">{{ $kelas->siswas_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.kelas.show', $kelas) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition-colors">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 rounded-xl bg-gray-50">
            <p class="text-gray-400 text-sm">Belum ada angkatan. Mulai dengan menambahkan angkatan baru.</p>
        </div>
        @endif
    </div>

</div>
@endsection
