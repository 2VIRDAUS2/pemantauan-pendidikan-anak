@extends('layouts.app')

@section('title', 'Input Nilai')

@section('content')
@php
    $ikonJenis = ['✏️', '📋', '📊', '🎓'];
@endphp

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Input Nilai Siswa</h1>
        <p class="text-gray-500 mt-1">Catat penilaian per jenis, tanggal, kelas, dan mata pelajaran.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Tambah Penilaian</h2>
                <p class="text-xs text-gray-400">Ikuti langkah di bawah untuk mencatat nilai.</p>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
            <p class="text-sm font-semibold text-red-700 mb-1">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($step >= 2 || $backParams !== null)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            @if($step >= 2)
            <ol class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                @foreach([1 => 'Jenis Penilaian', 2 => 'Tanggal', 3 => 'Kelas', 4 => 'Mata Pelajaran', 5 => 'Daftar Siswa'] as $nomor => $label)
                    <li class="px-3 py-1.5 rounded-full {{ $step >= $nomor ? 'bg-indigo-50 text-indigo-700' : 'bg-gray-50 text-gray-400' }}">
                        {{ $nomor }}. {{ $label }}
                    </li>
                @endforeach
            </ol>
            @endif

            @if($backParams !== null)
            <a href="{{ route('guru.nilai.index', $backParams) }}"
               class="inline-flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-800 font-medium whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali: pilih {{ $backLabel }}
            </a>
            @endif
        </div>
        @endif

        {{-- Langkah 1: jenis penilaian --}}
        @if($step === 1)
            <p class="text-sm text-gray-500 mb-4">Pilih jenis penilaian yang akan dicatat.</p>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($jenisList as $item)
                <a href="{{ route('guru.nilai.index', ['jenis' => $item->value]) }}"
                   class="group flex flex-col items-center gap-3 px-4 py-7 rounded-2xl border border-gray-200 bg-gray-50/60 hover:border-indigo-300 hover:bg-indigo-50 transition">
                    <span class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-2xl group-hover:scale-105 transition-transform">
                        {{ $ikonJenis[$loop->index] }}
                    </span>
                    <span class="text-sm font-semibold text-gray-800 group-hover:text-indigo-700">{{ $item->label() }}</span>
                    <span class="text-[11px] text-gray-400">Pilih penilaian</span>
                </a>
                @endforeach
            </div>
        @endif

        {{-- Langkah 2: tanggal --}}
        @if($step === 2)
            <p class="text-sm text-gray-500 mb-4">
                Jenis penilaian: <span class="font-semibold text-indigo-600">{{ $jenisLabel }}</span>
            </p>
            <form method="GET" action="{{ route('guru.nilai.index') }}" class="max-w-md">
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal Penilaian</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}" required
                           class="flex-1 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    <button type="submit" class="px-5 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                        Lanjut
                    </button>
                </div>
            </form>
        @endif

        {{-- Langkah 3: kelas --}}
        @if($step === 3)
            <p class="text-sm text-gray-500 mb-4">
                {{ $jenisLabel }} &middot; {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                &mdash; pilih kelas siswa.
            </p>
            @if($kelasList->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach($kelasList as $kelasOpsi)
                <a href="{{ route('guru.nilai.index', ['jenis' => $jenis, 'tanggal' => $tanggal, 'kelas' => $kelasOpsi->tingkat]) }}"
                   class="px-4 py-5 text-center rounded-2xl border border-gray-200 bg-gray-50/60 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition">
                    <span class="block text-sm font-semibold text-gray-700">Kelas {{ $kelasOpsi->tingkat }}</span>
                    <span class="block text-[11px] text-gray-400 mt-1">Angkatan {{ $kelasOpsi->tahun_angkatan }}</span>
                </a>
                @endforeach
            </div>
            @else
            <div class="rounded-xl bg-gray-50 py-10 text-center">
                <p class="text-sm text-gray-400">Belum ada angkatan aktif. Tambahkan angkatan terlebih dahulu dari menu Admin.</p>
            </div>
            @endif
        @endif

        {{-- Langkah 4: mata pelajaran --}}
        @if($step === 4)
            <p class="text-sm text-gray-500 mb-4">
                {{ $jenisLabel }} &middot; {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                &middot; Kelas {{ $kelas }} @if($angkatan !== null) (Angkatan {{ $angkatan->tahun_angkatan }}) @endif
                &mdash; pilih mata pelajaran.
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($mapelList as $mapelOpsi)
                <a href="{{ route('guru.nilai.index', ['jenis' => $jenis, 'tanggal' => $tanggal, 'kelas' => $kelas, 'mapel' => $mapelOpsi]) }}"
                   class="px-4 py-4 rounded-2xl border border-gray-200 bg-gray-50/60 text-sm font-medium text-gray-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition flex items-center justify-between">
                    {{ $mapelOpsi }}
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endforeach
            </div>
        @endif

        {{-- Langkah 5: daftar siswa & skor --}}
        @if($step === 5)
            <div class="flex flex-wrap items-center gap-2 mb-5 text-xs">
                <span class="px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">{{ $jenisLabel }}</span>
                <span class="px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">{{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</span>
                <span class="px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">Kelas {{ $kelas }}</span>
                @if($angkatan !== null)
                <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Angkatan {{ $angkatan->tahun_angkatan }}</span>
                @endif
                <span class="px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">{{ $mapel }}</span>
            </div>

            <form method="POST" action="{{ route('guru.nilai.store') }}">
                @csrf
                <input type="hidden" name="jenis_penilaian" value="{{ $jenis }}">
                <input type="hidden" name="tanggal_penilaian" value="{{ $tanggal }}">
                <input type="hidden" name="kelas" value="{{ $kelas }}">
                <input type="hidden" name="mata_pelajaran" value="{{ $mapel }}">

                @if($siswas->isNotEmpty())
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                <th class="px-4 py-3">Nama Siswa</th>
                                <th class="px-4 py-3">NISN</th>
                                <th class="px-4 py-3 w-56">Skor (0 - 100)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($siswas as $siswa)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                            {{ substr($siswa->nama_siswa, 0, 1) }}
                                        </div>
                                        <span class="font-semibold text-gray-800">{{ $siswa->nama_siswa }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $siswa->nisn }}</td>
                                <td class="px-4 py-3">
                                    <input type="number" name="nilai[{{ $siswa->id }}]" min="0" max="100" step="0.01"
                                           value="{{ old('nilai.' . $siswa->id, $nilaiExisting->get($siswa->id)?->skor) }}"
                                           placeholder="Kosongkan jika tidak dinilai"
                                           class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors placeholder:text-gray-400">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-xs text-gray-400">Kosongkan skor untuk siswa yang tidak dinilai.</p>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-500 text-white text-sm font-semibold rounded-xl hover:bg-indigo-600 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Penilaian
                    </button>
                </div>
                @else
                <div class="text-center py-10 rounded-xl bg-gray-50">
                    <p class="text-gray-400 text-sm">Belum ada siswa di kelas {{ $kelas }}@if($angkatan !== null) (Angkatan {{ $angkatan->tahun_angkatan }})@endif.</p>
                    <a href="{{ route('guru.nilai.index', ['jenis' => $jenis, 'tanggal' => $tanggal]) }}" class="mt-2 inline-block text-sm text-indigo-600 hover:text-indigo-800 font-medium">Pilih kelas lain</a>
                </div>
                @endif
            </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Riwayat Penilaian Terbaru</h2>
        </div>

        @if($recentNilai->isNotEmpty())
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Mata Pelajaran</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recentNilai as $nilai)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ optional($nilai->siswa)->nama_siswa ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $nilai->mata_pelajaran }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $nilai->jenis_penilaian?->label() ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $nilai->tanggal_penilaian?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <span class="inline-flex px-3 py-1 rounded-lg text-sm font-bold @if($nilai->skor >= 75) text-emerald-600 bg-emerald-50 @elseif($nilai->skor >= 50) text-amber-600 bg-amber-50 @else text-red-600 bg-red-50 @endif">
                                {{ $nilai->skor }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <p class="text-gray-400 text-sm">Belum ada data nilai yang tercatat.</p>
        </div>
        @endif
    </div>

</div>
@endsection
