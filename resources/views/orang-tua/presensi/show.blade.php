@extends('layouts.app')

@section('title', 'Presensi - ' . $siswa->nama_siswa)

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('orang-tua.presensi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-purple-600 font-medium transition mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-purple-500/30">📅</div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $siswa->nama_siswa }}</h1>
                <p class="text-sm text-gray-500">Kelas {{ $siswa->kelas }} &bull; NISN: {{ $siswa->nisn }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100 text-center">
            <p class="text-xs font-bold text-emerald-500 uppercase tracking-wider">Hadir</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $rekap['hadir'] }}</p>
        </div>
        <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-100 text-center">
            <p class="text-xs font-bold text-yellow-500 uppercase tracking-wider">Izin</p>
            <p class="text-2xl font-extrabold text-yellow-600 mt-1">{{ $rekap['izin'] }}</p>
        </div>
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 text-center">
            <p class="text-xs font-bold text-blue-500 uppercase tracking-wider">Sakit</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $rekap['sakit'] }}</p>
        </div>
        <div class="bg-red-50 rounded-xl p-4 border border-red-100 text-center">
            <p class="text-xs font-bold text-red-400 uppercase tracking-wider">Alpha</p>
            <p class="text-2xl font-extrabold text-red-500 mt-1">{{ $rekap['alpha'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Riwayat Presensi</h2>
        </div>

        <div class="overflow-x-auto max-h-[560px] overflow-y-auto">
            <table class="w-full text-sm">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $statusMap = [
                            'hadir' => ['class' => 'bg-emerald-100 text-emerald-700 border border-emerald-200', 'icon' => '✅', 'label' => 'Hadir'],
                            'izin' => ['class' => 'bg-yellow-100 text-yellow-700 border border-yellow-200', 'icon' => '📋', 'label' => 'Izin'],
                            'sakit' => ['class' => 'bg-blue-100 text-blue-700 border border-blue-200', 'icon' => '🤒', 'label' => 'Sakit'],
                            'alpha' => ['class' => 'bg-red-100 text-red-700 border border-red-200', 'icon' => '❌', 'label' => 'Alpha'],
                        ];
                    @endphp
                    @forelse($presensi as $item)
                        @php $s = $statusMap[$item->status] ?? ['class' => 'bg-gray-100 text-gray-500 border border-gray-200', 'icon' => '❓', 'label' => $item->status]; @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-3 text-gray-400 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 text-gray-600 font-medium">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $s['class'] }}">{{ $s['icon'] }} {{ $s['label'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center">
                                <span class="text-3xl">📭</span>
                                <p class="text-sm text-gray-400 mt-2 font-medium">Belum ada data presensi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
