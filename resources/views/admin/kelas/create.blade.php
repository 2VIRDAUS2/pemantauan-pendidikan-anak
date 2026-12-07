@extends('layouts.app')

@section('title', 'Tambah Angkatan')

@section('content')
<div class="space-y-6 max-w-2xl">

    <div>
        <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-800 font-medium mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke daftar angkatan
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Angkatan Baru</h1>
        <p class="text-gray-500 mt-1">Angkatan adalah kelompok siswa dengan tahun masuk yang sama.</p>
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

        <form method="POST" action="{{ route('admin.kelas.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="tahun_angkatan" class="block text-sm font-medium text-gray-700 mb-2">Tahun Angkatan</label>
                <input type="number" id="tahun_angkatan" name="tahun_angkatan" value="{{ old('tahun_angkatan', date('Y')) }}" min="1901" max="2155" required
                       placeholder="2026"
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                <p class="text-xs text-gray-400 mt-1">Misalnya 2026 untuk angkatan tahun 2026.</p>
            </div>

            <div>
                <label for="tingkat" class="block text-sm font-medium text-gray-700 mb-2">Tingkat Kelas Awal</label>
                <select id="tingkat" name="tingkat" required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    @foreach(range(1, 6) as $tingkat)
                    <option value="{{ $tingkat }}" @selected(old('tingkat') == $tingkat)>Kelas {{ $tingkat }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Satu tingkat hanya boleh dipakai satu angkatan aktif.</p>
            </div>

            <div>
                <label for="wali_kelas_id" class="block text-sm font-medium text-gray-700 mb-2">Wali Kelas</label>
                <select id="wali_kelas_id" name="wali_kelas_id"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    <option value="">Belum ditentukan</option>
                    @foreach($guruList as $id => $nama)
                    <option value="{{ $id }}" @selected(old('wali_kelas_id') == $id)>{{ $nama }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Wali kelas mengajar mapel umum kelas ini. Boleh diisi nanti lewat menu Edit.</p>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                <a href="{{ route('admin.kelas.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    Simpan Angkatan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
