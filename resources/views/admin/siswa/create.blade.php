@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
<div class="space-y-6 max-w-3xl">

    <div>
        <a href="{{ route('admin.kelas.show', $kelas) }}" class="inline-flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-800 font-medium mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke detail angkatan
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Siswa</h1>
        <p class="text-gray-500 mt-1">Akun orang tua akan dibuat otomatis bersamaan dengan siswa.</p>
    </div>

    <div class="bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 text-sm text-indigo-700">
        Angkatan <strong>{{ $kelas->tahun_angkatan }}</strong> &middot; Tingkat <strong>Kelas {{ $kelas->tingkat }}</strong>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
            <p class="text-sm font-semibold text-red-700 mb-1">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.siswa.store', $kelas) }}" class="space-y-6">
            @csrf

            <div>
                <h2 class="text-base font-semibold text-gray-900 mb-4">Data Siswa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nisn" class="block text-sm font-medium text-gray-700 mb-2">NISN</label>
                        <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}" required maxlength="20"
                               placeholder="0012345001"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label for="nama_siswa" class="block text-sm font-medium text-gray-700 mb-2">Nama Siswa</label>
                        <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required
                               placeholder="Nama lengkap siswa"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <h2 class="text-base font-semibold text-gray-900 mb-1">Data Akun Orang Tua</h2>
                <p class="text-xs text-gray-400 mb-4">Akun ini dipakai orang tua untuk melihat data anaknya.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="orang_tua_nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Orang Tua</label>
                        <input type="text" id="orang_tua_nama" name="orang_tua_nama" value="{{ old('orang_tua_nama') }}" required
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label for="orang_tua_email" class="block text-sm font-medium text-gray-700 mb-2">Email Orang Tua</label>
                        <input type="email" id="orang_tua_email" name="orang_tua_email" value="{{ old('orang_tua_email') }}" required
                               placeholder="nama@example.com"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="orang_tua_password" class="block text-sm font-medium text-gray-700 mb-2">Password Orang Tua</label>
                        <input type="password" id="orang_tua_password" name="orang_tua_password" required minlength="8"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                        <p class="text-xs text-gray-400 mt-1">Minimal 8 karakter.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                <a href="{{ route('admin.kelas.show', $kelas) }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    Simpan Siswa
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
