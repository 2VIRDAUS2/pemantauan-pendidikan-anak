@extends('layouts.app')

@section('title', 'Detail Angkatan '.$kelas->tahun_angkatan)

@section('content')
<div class="space-y-6">

    <div>
        <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-800 font-medium mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke daftar angkatan
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $kelas->nama }}</h1>
                <p class="text-gray-500 mt-1">
                    @if($kelas->isLulus())
                        Status: <span class="font-semibold text-emerald-600">Lulus</span>
                    @else
                        Tingkat saat ini: <span class="font-semibold text-indigo-600">Kelas {{ $kelas->tingkat }}</span>
                    @endif
                    &middot; {{ $kelas->siswas->count() }} siswa
                    &middot; Wali Kelas: <span class="font-semibold text-indigo-600">{{ $kelas->waliKelas?->name ?? 'Belum ditentukan' }}</span>
                </p>
                <p class="text-xs text-gray-400 mt-2">Tombol <strong>Naik Kelas Serentak</strong> ada di halaman daftar angkatan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.siswa.create', $kelas) }}" class="px-4 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    + Tambah Siswa
                </a>
                @if(! $kelas->isLulus() && $kelas->tingkat >= 6)
                <form method="POST" action="{{ route('admin.kelas.tandai-lulus', $kelas) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold rounded-xl transition-colors">
                        Tandai Lulus
                    </button>
                </form>
                @endif
                <a href="{{ route('admin.kelas.edit', $kelas) }}" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-semibold rounded-xl transition-colors">
                    Edit
                </a>
                <span class="hidden sm:inline-block w-px h-8 bg-gray-200 mx-1" aria-hidden="true"></span>
                <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" onsubmit="return confirm('Hapus angkatan {{ $kelas->tahun_angkatan }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 bg-white border border-red-200 text-red-500 hover:bg-red-50 text-sm font-semibold rounded-xl transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Daftar Siswa</h2>

        @if($kelas->siswas->isNotEmpty())
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">NISN</th>
                        <th class="px-4 py-3">Akun Orang Tua</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kelas->siswas as $siswa)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $siswa->nama_siswa }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $siswa->nisn }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ optional($siswa->orangTua)->email ?? '-' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.siswa.edit', [$kelas, $siswa]) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.siswa.destroy', [$kelas, $siswa]) }}" class="inline" onsubmit="return confirm('Hapus siswa {{ $siswa->nama_siswa }} beserta akun orang tuanya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-500 hover:text-red-700 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 rounded-xl bg-gray-50">
            <p class="text-gray-400 text-sm">Belum ada siswa di angkatan ini.</p>
            <a href="{{ route('admin.siswa.create', $kelas) }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-800 font-semibold">Tambah siswa pertama</a>
        </div>
        @endif
    </div>

</div>
@endsection
