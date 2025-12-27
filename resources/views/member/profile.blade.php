@extends('member.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center gap-2">
        <ion-icon name="person-circle-outline"
            class="text-3xl text-indigo-500"></ion-icon>
        <h1 class="text-2xl font-bold
                   text-slate-900 dark:text-white">
            Profil Saya
        </h1>
    </div>

    <p class="text-sm text-slate-500 dark:text-slate-400">
        Kelola informasi akun dan data kontak Anda.
    </p>
    @if ($errors->any())
    <div class="rounded-xl p-4
                bg-red-100 dark:bg-red-500/10
                text-red-700 dark:text-red-400 text-sm">
        <ul class="list-disc pl-4">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- CARD --}}
    <div class="rounded-3xl
                border border-slate-200 dark:border-white/10
                bg-white dark:bg-slate-900
                p-6">
        {{-- HEADER --}}
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl
                bg-indigo-100 dark:bg-indigo-500/10
                flex items-center justify-center">
                <ion-icon name="id-card-outline"
                    class="text-2xl text-indigo-600 dark:text-indigo-400"></ion-icon>
            </div>
            <div>
                <h2 class="text-lg font-semibold
                   text-slate-900 dark:text-white">
                    Informasi Akun
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Perbarui data pribadi dan kontak Anda
                </p>
            </div>
        </div>

        <form method="POST"
            action="{{ route('member.profile.update') }}"
            class="space-y-5">
            @csrf

            {{-- NAMA --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Nama Lengkap
                </label>
                <div class="relative mt-1">
                    <ion-icon name="person-outline"
                        class="absolute left-4 top-1/2 -translate-y-1/2
                                     text-slate-400"></ion-icon>
                    <input name="nama"
                        value="{{ $pelanggan->nama }}"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                                  bg-slate-50 dark:bg-slate-950/40
                                  border border-slate-300 dark:border-white/10
                                  text-slate-900 dark:text-white
                                  outline-none
                                  focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- NO WA & KOTA --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- NO WA --}}
                <div>
                    <label class="text-xs text-slate-500 dark:text-slate-400">
                        No WhatsApp
                    </label>
                    <div class="relative mt-1">
                        <ion-icon name="logo-whatsapp"
                            class="absolute left-4 top-1/2 -translate-y-1/2
                                         text-green-500"></ion-icon>
                        <input name="no_wa"
                            value="{{ $pelanggan->no_wa }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full pl-11 pr-4 py-3 rounded-2xl
                                      bg-slate-50 dark:bg-slate-950/40
                                      border border-slate-300 dark:border-white/10
                                      text-slate-900 dark:text-white
                                      outline-none
                                      focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                {{-- KOTA --}}
                <div>
                    <label class="text-xs text-slate-500 dark:text-slate-400">
                        Kota
                    </label>
                    <div class="relative mt-1">
                        <ion-icon name="location-outline"
                            class="absolute left-4 top-1/2 -translate-y-1/2
                                         text-slate-400"></ion-icon>
                        <input name="kota"
                            value="{{ $pelanggan->kota }}"
                            class="w-full pl-11 pr-4 py-3 rounded-2xl
                                      bg-slate-50 dark:bg-slate-950/40
                                      border border-slate-300 dark:border-white/10
                                      text-slate-900 dark:text-white
                                      outline-none
                                      focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

            </div>

            {{-- PERUSAHAAN --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Perusahaan / Instansi
                </label>
                <div class="relative mt-1">
                    <ion-icon name="business-outline"
                        class="absolute left-4 top-1/2 -translate-y-1/2
                                     text-slate-400"></ion-icon>
                    <input name="perusahaan"
                        value="{{ $pelanggan->perusahaan }}"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                                  bg-slate-50 dark:bg-slate-950/40
                                  border border-slate-300 dark:border-white/10
                                  text-slate-900 dark:text-white
                                  outline-none
                                  focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- CATATAN --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Catatan
                </label>
                <div class="relative mt-1">
                    <ion-icon name="document-text-outline"
                        class="absolute left-4 top-4
                                     text-slate-400"></ion-icon>
                    <textarea name="catatan"
                        rows="3"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                                     bg-slate-50 dark:bg-slate-950/40
                                     border border-slate-300 dark:border-white/10
                                     text-slate-900 dark:text-white
                                     outline-none
                                     focus:ring-2 focus:ring-indigo-500">{{ $pelanggan->catatan }}</textarea>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="pt-2">
                <button
                    class="w-full flex items-center justify-center gap-2
                           py-3 rounded-2xl
                           bg-gradient-to-r from-indigo-600 to-purple-600
                           text-white font-semibold
                           hover:opacity-90 transition">
                    <ion-icon name="save-outline"></ion-icon>
                    Simpan Perubahan
                </button>
            </div>

        </form>


    </div>
    {{-- KEAMANAN AKUN --}}
    <div class="rounded-3xl
            border border-slate-200 dark:border-white/10
            bg-white dark:bg-slate-900
            p-6 space-y-5">

        {{-- HEADER --}}
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl
                    bg-indigo-100 dark:bg-indigo-500/10
                    flex items-center justify-center">
                <ion-icon name="shield-checkmark-outline"
                    class="text-2xl text-indigo-600 dark:text-indigo-400"></ion-icon>
            </div>
            <div>
                <h2 class="text-lg font-semibold
                       text-slate-900 dark:text-white">
                    Keamanan Akun
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Kelola email & kata sandi akun Anda
                </p>
            </div>
        </div>

        {{-- FORM --}}
        <form method="POST"
            action="{{ route('member.profile.account.update') }}"
            class="space-y-4">
            @csrf

            {{-- EMAIL --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Email
                </label>
                <div class="relative mt-1">
                    <ion-icon name="mail-outline"
                        class="absolute left-4 top-1/2 -translate-y-1/2
                                 text-slate-400"></ion-icon>
                    <input name="email"
                        value="{{ $auth->email ?? '' }}"
                        required
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                              bg-slate-50 dark:bg-slate-950/40
                              border border-slate-300 dark:border-white/10
                              text-slate-900 dark:text-white
                              outline-none
                              focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- PASSWORD BARU --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Password Baru <span class="text-slate-400">(opsional)</span>
                </label>
                <div class="relative mt-1">
                    <ion-icon name="lock-closed-outline"
                        class="absolute left-4 top-1/2 -translate-y-1/2
                                 text-slate-400"></ion-icon>
                    <input type="password"
                        name="password"
                        placeholder="••••••••"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                              bg-slate-50 dark:bg-slate-950/40
                              border border-slate-300 dark:border-white/10
                              text-slate-900 dark:text-white
                              outline-none
                              focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div>
                <label class="text-xs text-slate-500 dark:text-slate-400">
                    Konfirmasi Password
                </label>
                <div class="relative mt-1">
                    <ion-icon name="lock-open-outline"
                        class="absolute left-4 top-1/2 -translate-y-1/2
                                 text-slate-400"></ion-icon>
                    <input type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl
                              bg-slate-50 dark:bg-slate-950/40
                              border border-slate-300 dark:border-white/10
                              text-slate-900 dark:text-white
                              outline-none
                              focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- INFO --}}
            <div class="flex items-start gap-2
                    text-xs text-slate-500 dark:text-slate-400
                    bg-slate-100 dark:bg-slate-800/50
                    rounded-xl p-3">
                <ion-icon name="information-circle-outline"
                    class="text-lg"></ion-icon>
                <div>
                    Kosongkan password jika Anda hanya ingin mengganti email.
                </div>
            </div>

            {{-- ACTION --}}
            <button
                class="w-full flex items-center justify-center gap-2
                   py-3 rounded-2xl
                   bg-gradient-to-r from-indigo-600 to-purple-600
                   text-white font-semibold
                   hover:opacity-90 transition">
                <ion-icon name="save-outline"></ion-icon>
                Simpan Keamanan Akun
            </button>
        </form>
    </div>


</div>
@endsection