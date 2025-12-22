@extends('ortu.layouts.app')

@section('title', 'Ajukan Izin Siswa')

@section('content')
<div class="p-4 space-y-6">

    {{-- Judul --}}
    <div>
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <ion-icon name="log-out-outline" class="text-green-600 text-xl"></ion-icon>
            Ajukan Izin Keluar
        </h2>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            Form ini digunakan untuk mengajukan izin santri keluar pesantren.
        </p>
    </div>

    {{-- Kartu info siswa terpilih --}}
    @if($siswa)
    <div class="p-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl shadow-lg flex items-center gap-4">
        <img src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('images/user.png') }}"
             class="w-14 h-14 rounded-full object-cover ring-2 ring-white shadow">
        <div>
            <p class="font-bold text-base">{{ $siswa->nama }}</p>
            <p class="text-xs opacity-90">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
        </div>
    </div>
    @endif

    <form action="{{ route('ortu.izin.store') }}" method="POST" class="space-y-5" id="form-izin">
        @csrf

        {{-- siswa yang sedang dipilih --}}
        <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">

        {{-- Alasan --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Alasan Izin</label>
            <textarea name="alasan"
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 shadow-sm p-3 mt-1 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Contoh: Keperluan keluarga"
                rows="3"
                required></textarea>
        </div>

        {{-- Data Penjemput --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Penjemput</label>
                <input name="wali_penjemput"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 shadow-sm p-3 mt-1"
                    placeholder="Contoh: Bapak Ahmad" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Hubungan Penjemput</label>
                <input name="hubungan_penjemput"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 shadow-sm p-3 mt-1"
                    placeholder="Contoh: Ayah / Paman / Kakak" required>
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">No HP Penjemput <span class="text-xs text-gray-500">(Opsional)</span></label>
            <input name="no_hp_penjemput"
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 shadow-sm p-3 mt-1"
                placeholder="08xxxxxxxxxx">
        </div>

        {{-- Waktu Keluar --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Waktu Keluar</label>
            <input type="datetime-local" name="waktu_keluar"
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 shadow-sm p-3 mt-1"
                min="{{ now()->format('Y-m-d\TH:i') }}"
                required>
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full py-3 rounded-lg bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition"
            id="btn-submit">
            Ajukan Izin
        </button>
    </form>
</div>

<script>
document.getElementById('form-izin').addEventListener('submit', () => {
    const btn = document.getElementById('btn-submit');
    btn.disabled = true;
    btn.innerHTML = 'Mengirim...';
});
</script>
@endsection
