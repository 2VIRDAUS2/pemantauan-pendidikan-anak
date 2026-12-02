@extends('layouts.app')

@section('title', 'Kelas / Angkatan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelas / Angkatan</h1>
            <p class="text-gray-500 mt-1">Satu angkatan berisi siswa dengan tahun masuk yang sama. Tingkat kelasnya bisa disesuaikan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.kelas.naik-kelas-serentak') }}" onsubmit="return confirm('Naikkan semua angkatan aktif secara serentak? Angkatan di kelas 6 akan dinyatakan lulus.')">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    Naik Kelas Serentak
                </button>
            </form>
            <a href="{{ route('admin.kelas.create') }}" class="px-5 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors text-center">
                + Tambah Angkatan
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
            <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($kelasList->isNotEmpty())
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-4 py-3">Angkatan</th>
                        <th class="px-4 py-3">Tingkat Saat Ini</th>
                        <th class="px-4 py-3 text-right">Siswa</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kelasList as $kelas)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $kelas->nama }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-lg {{ $kelas->isLulus() ? 'bg-emerald-50 text-emerald-700' : 'bg-indigo-50 text-indigo-700' }} text-xs font-bold">
                                {{ $kelas->isLulus() ? 'Lulus' : 'Kelas '.$kelas->tingkat }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-gray-600">{{ $kelas->siswas_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.kelas.show', $kelas) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition-colors">Detail</a>
                                <a href="{{ route('admin.kelas.edit', $kelas) }}" class="px-3 py-1.5 rounded-lg border border-amber-200 text-amber-700 hover:bg-amber-50 text-xs font-semibold transition-colors">Edit</a>
                                <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" class="inline" onsubmit="return confirm('Hapus angkatan {{ $kelas->tahun_angkatan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold transition-colors">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 rounded-xl bg-gray-50">
            <p class="text-gray-400 text-sm">Belum ada angkatan terdaftar.</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Akun Guru</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola akun guru untuk wali kelas, pengajar jadwal, absensi, dan penilaian.</p>
            </div>
            <a href="{{ route('admin.guru.create') }}" class="px-5 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors text-center">
                + Tambah Guru
            </a>
        </div>

        @if($guruList->isNotEmpty())
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-4 py-3">Nama Guru</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($guruList as $guru)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $guru->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $guru->email }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.guru.edit', $guru) }}" class="px-3 py-1.5 rounded-lg border border-amber-200 text-amber-700 hover:bg-amber-50 text-xs font-semibold transition-colors">Edit</a>
                                <form method="POST" action="{{ route('admin.guru.destroy', $guru) }}" class="inline" onsubmit="return confirm('Hapus akun guru {{ $guru->name }}? Jika dia wali kelas atau pengajar jadwal, relasi terkait akan otomatis menjadi Belum ditentukan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold transition-colors">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 rounded-xl bg-gray-50">
            <p class="text-gray-400 text-sm">Belum ada akun guru terdaftar.</p>
        </div>
        @endif
    </div>

</div>
@endsection
