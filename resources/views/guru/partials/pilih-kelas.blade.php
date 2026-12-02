<div>
    <label for="kelas" class="block text-sm font-medium text-gray-700 mb-1.5">Kelas</label>
    <select name="kelas" id="kelas" onchange="this.form.submit()"
        class="w-full rounded-xl border-gray-200 border bg-gray-50 px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
        @forelse($kelasList as $opsi)
        <option value="{{ $opsi->tingkat }}" @selected((string) $selectedKelas === (string) $opsi->tingkat)>Kelas {{ $opsi->tingkat }}</option>
        @empty
        <option value="">Belum ada angkatan aktif</option>
        @endforelse
    </select>

    @if($angkatan !== null)
    <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Angkatan {{ $angkatan->tahun_angkatan }}
    </p>
    @else
    <p class="mt-2 text-xs text-amber-600">Belum ada angkatan aktif untuk kelas ini.</p>
    @endif
</div>
