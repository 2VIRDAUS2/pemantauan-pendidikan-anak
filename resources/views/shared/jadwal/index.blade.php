@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Jadwal Pelajaran</h1>
        <p class="text-gray-500 mt-1">
            @if(auth()->user()->isAdmin())
                Atur jadwal pelajaran per angkatan: kelas, mapel, hari, dan jam.
            @elseif(auth()->user()->isGuru())
                Lihat jadwal pelajaran yang telah diatur Admin.
            @else
                Jadwal pelajaran untuk anak Anda.
            @endif
        </p>
    </div>

    <div class="flex gap-2 overflow-x-auto pb-2">
        @forelse($kelasList as $kelas)
        <a href="{{ route('jadwal.index', ['kelas' => $kelas->tingkat]) }}"
           class="px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap transition-all
                  {{ (string) $selectedKelas === (string) $kelas->tingkat
                     ? 'bg-indigo-500 text-white shadow-sm'
                     : 'bg-white text-gray-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600' }}">
            Kelas {{ $kelas->tingkat }}
            <span class="block text-[10px] font-medium mt-0.5 {{ (string) $selectedKelas === (string) $kelas->tingkat ? 'text-indigo-100' : 'text-gray-400' }}">
                Angkatan {{ $kelas->tahun_angkatan }}{{ $kelas->isLulus() ? ' · Lulus (Arsip)' : '' }}
            </span>
        </a>
        @empty
        <p class="text-sm text-gray-400 py-2">
            {{ auth()->user()->isOrangTua() ? 'Belum ada data kelas untuk anak Anda.' : 'Belum ada angkatan aktif.' }}
        </p>
        @endforelse
    </div>

    @if($angkatan !== null)
    <div class="rounded-xl bg-indigo-50 border border-indigo-100 px-4 py-3 text-xs text-indigo-700">
        Menampilkan jadwal <strong>Kelas {{ $angkatan->tingkat }}</strong> &middot;
        <strong>Angkatan {{ $angkatan->tahun_angkatan }}</strong> &middot;
        Wali Kelas: {{ $angkatan->waliKelas?->name ?? 'Belum ditentukan' }}
        @if(auth()->user()->isOrangTua())
            &middot; Untuk: <strong>{{ $anakPerKelas->get($angkatan->id, '-') }}</strong>
        @endif
        @if($angkatan->isLulus())
            &middot; <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 border border-amber-200 font-semibold">Arsip · Lulus</span>
        @endif
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Tambah Jadwal Baru</h2>
        </div>

        <form method="POST" action="{{ route('jadwal.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <span class="block text-sm font-medium text-gray-700 mb-2">Kelas</span>
                    <div class="w-full rounded-xl border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-700">
                        Kelas {{ $angkatan?->tingkat ?? $selectedKelas }} &middot; Angkatan {{ $angkatan?->tahun_angkatan ?? '-' }}
                    </div>
                    <input type="hidden" name="kelas" id="kelas" value="{{ $selectedKelas }}">
                    <p class="text-xs text-gray-400 mt-1">Mengikuti kelas yang dipilih di atas.</p>
                </div>
                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700 mb-2">Hari</label>
                    <select name="hari" id="hari" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                        <option value="">Pilih Hari</option>
                        @foreach($hariList as $hari)
                        <option value="{{ $hari }}">{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="mata_pelajaran" class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran</label>
                    <select name="mata_pelajaran" id="mata_pelajaran" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                        <option value="">Pilih Mata Pelajaran</option>
                        @foreach($mapelList as $mapel)
                        <option value="{{ $mapel }}">{{ $mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-2">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                </div>
                <div>
                    <label for="jam_selesai" class="block text-sm font-medium text-gray-700 mb-2">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" required
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                </div>
                <div>
                    <label for="pengajar_id" class="block text-sm font-medium text-gray-700 mb-2">Pengajar (opsional)</label>
                    <select name="pengajar_id" id="pengajar_id"
                        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                        <option value="">Wali Kelas (default)</option>
                        @foreach($guruList as $id => $nama)
                        <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <p class="text-xs text-gray-400">Kosongkan pengajar untuk mapel umum (diajar wali kelas). Untuk Agama, PJOK, atau mapel dengan guru sendiri, pilih pengajar khusus.</p>

            @foreach(['kelas', 'hari', 'jam_mulai', 'jam_selesai', 'mata_pelajaran', 'pengajar_id'] as $field)
            @error($field)
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
            @endforeach

            <div>
                <button type="submit" class="px-6 py-2.5 bg-indigo-500 text-white text-sm font-semibold rounded-xl hover:bg-indigo-600 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Jadwal
                </button>
            </div>
        </form>
    </div>
    @endif

    @foreach($hariList as $hari)
    @php
        $jadwalHari = ($jadwals->get($hari) ?? collect())->sortBy('jam_mulai');
    @endphp
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <h2 class="text-lg font-semibold text-gray-900">{{ $hari }}</h2>
        </div>

        @if($jadwalHari->count() > 0)
        <div class="divide-y divide-gray-50">
            @foreach($jadwalHari as $jadwal)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 text-center flex-shrink-0">
                        <p class="text-xs text-gray-400 font-medium">{{ $jadwal->jam_mulai }}</p>
                        <div class="w-0.5 h-2 bg-gray-200 mx-auto my-0.5 rounded"></div>
                        <p class="text-xs text-gray-400 font-medium">{{ $jadwal->jam_selesai }}</p>
                    </div>
                    <div class="w-px h-10 bg-indigo-200 rounded flex-shrink-0"></div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $jadwal->mata_pelajaran }}</p>
                        <p class="text-xs text-gray-500">{{ $jadwal->pengajar_label }}</p>
                    </div>
                </div>
                @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('jadwal.destroy', $jadwal) }}" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-gray-400 text-sm">Tidak ada jadwal untuk hari ini</p>
        </div>
        @endif
    </div>
    @endforeach

</div>
@endsection
