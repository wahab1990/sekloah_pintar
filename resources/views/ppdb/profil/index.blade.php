@extends('ppdb.layout')

@section('content')

{{-- HEADER --}}
<div class="bg-gradient-to-r from-green-600 to-emerald-600 dark:from-green-700 dark:to-emerald-700 
    p-6 rounded-3xl shadow-xl text-white mb-6">
    <h2 class="text-xl font-extrabold">Profil Wali</h2>
    <p class="text-xs opacity-90">Kelola informasi akun & kontak Anda</p>
</div>

{{-- SUCCESS --}}
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-600 text-green-700 text-sm p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

{{-- FORM --}}
<form action="{{ route('ppdb.profil.update') }}" method="POST" class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-6 space-y-5">
    @csrf

    {{-- Nama --}}
    <div>
        <label class="font-semibold text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="person-outline" class="text-green-600 text-lg"></ion-icon>
            Nama Lengkap
        </label>
        <input type="text" name="nama" value="{{ old('nama', $wali->nama) }}"
            class="mt-1 w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
            focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm" required>
    </div>

    {{-- Email --}}
    <div>
        <label class="font-semibold text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="mail-outline" class="text-green-600 text-lg"></ion-icon>
            Email
        </label>
        <input type="email" name="email" value="{{ old('email', $wali->email) }}"
            class="mt-1 w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
            focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm" required>
    </div>

    {{-- No HP --}}
    <div>
        <label class="font-semibold text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="call-outline" class="text-green-600 text-lg"></ion-icon>
            Nomor WhatsApp
        </label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $wali->no_hp) }}"
            class="mt-1 w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
            focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm" required>
        <small class="text-[11px] text-gray-500 dark:text-gray-400">Contoh: 081234567890</small>
    </div>

    {{-- Password --}}
    <div>
        <label class="font-semibold text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="key-outline" class="text-green-600 text-lg"></ion-icon>
            Password Baru
        </label>
        <input type="password" name="password"
            class="mt-1 w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600
            focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm">
        <small class="text-[11px] text-gray-500 dark:text-gray-400">Opsional — isi jika ingin ganti password</small>
    </div>

    {{-- Submit --}}
    <button type="submit"
        class="w-full bg-gradient-to-r from-green-600 to-emerald-700 hover:to-emerald-800 
        text-white py-3 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl active:scale-95 transition-all
        flex items-center justify-center gap-2">
        <ion-icon name="save-outline"></ion-icon>
        Simpan Perubahan
    </button>

</form>

@endsection
