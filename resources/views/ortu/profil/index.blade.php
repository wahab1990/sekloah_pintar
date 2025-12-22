@extends('ortu.layouts.app')

@section('title', 'Profil Orang Tua')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 max-w-xl mx-auto">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-6 border-b border-gray-200 dark:border-gray-700 pb-3">
            <ion-icon name="person-circle-outline" class="text-4xl text-indigo-500"></ion-icon>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Profil Orang Tua</h2>
        </div>

        {{-- Flash --}}
        @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 dark:bg-red-800 dark:text-red-200">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('ortu.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- FOTO --}}
            <div class="flex flex-col items-center">
                @php
                $foto = $wali->foto;
                $path = public_path('storage/' . $foto);

                if ($foto && file_exists($path)) {
                // Contoh: storage/wali_santri/nama-file.jpg
                $fotoUrl = asset('storage/' . $foto);
                } else {
                // Fallback avatar otomatis
                $nama = urlencode($wali->nama ?? 'User');
                $fotoUrl = "https://ui-avatars.com/api/?name={$nama}&background=FF6B35&color=fff";
                }
                @endphp

                <div class="relative">
                    <img id="fotoPreview"
                        src="{{ $fotoUrl }}"
                        class="w-28 h-28 rounded-full object-cover border-4 border-indigo-500 shadow-lg">

                    <label for="foto"
                        class="absolute bottom-0 right-0 bg-gradient-to-r from-indigo-500 to-purple-500 text-white p-2 rounded-full cursor-pointer hover:scale-110 transition">
                        <ion-icon name="camera-outline" class="text-lg"></ion-icon>
                    </label>
                </div>

                <input type="file" id="foto" name="foto" class="hidden" accept="image/*">
            </div>

            {{-- Nama --}}
            <div>
                <label class="block mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $wali->nama) }}"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">
            </div>

            {{-- Email --}}
            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $wali->email) }}"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">
            </div>

            {{-- No HP --}}
            <div>
                <label class="block mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $wali->no_hp) }}"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700" placeholder="08xxxxxxxxxx">
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">{{ old('alamat', $wali->alamat) }}</textarea>
            </div>

            {{-- Pekerjaan --}}
            <div>
                <label class="block mb-1">Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $wali->pekerjaan) }}"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">
            </div>
            {{-- Daily Limit --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Batas Transaksi Harian (Rp)</label>
                <input type="text" id="daily_limit_display"
                    value="{{ number_format(old('daily_limit', $wali->daily_limit), 0, ',', '.') }}"
                    class="w-full px-4 py-2 rounded-lg border dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                <input type="hidden" id="daily_limit" name="daily_limit" value="{{ old('daily_limit', $wali->daily_limit) }}">
            </div>
            {{-- Password --}}
            <div>
                <label class="block mb-1">Password Baru (opsional)</label>
                <input type="password" name="password"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">
            </div>

            {{-- Konfirmasi --}}
            <div>
                <label class="block mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-4 py-2 rounded-lg border bg-gray-50 dark:bg-gray-700">
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg font-bold shadow hover:scale-105 transition">
                Simpan Perubahan
            </button>

        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('foto')?.addEventListener('change', e => {
        document.getElementById('fotoPreview').src = URL.createObjectURL(e.target.files[0]);
    });
</script>
@endpush
@endsection