<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

@php
    $setting = \App\Models\Setting::first();
    $logo = $setting?->logo ? asset('storage/'.$setting->logo) : null;
    $namaSekolah = $setting->nama_sekolah ?? 'PPDB Sekolah';
@endphp

<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP - {{ $namaSekolah }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png"
          href="{{ $logo ?? asset('images/default-favicon.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        };
    </script>

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body id="bodyPage"
      class="min-h-screen flex items-center justify-center text-gray-900 dark:text-gray-100
             bg-gradient-to-br from-green-600 to-teal-700
             dark:from-gray-900 dark:to-gray-800 transition-all duration-500">

    <div class="w-full max-w-md bg-white dark:bg-gray-900 shadow-2xl rounded-3xl p-8
                border border-green-400 dark:border-gray-700 transition-all duration-500">

        {{-- Logo --}}
        <div class="flex justify-center animate-fadeIn">
            @if($logo)
                <img src="{{ $logo }}"
                     class="w-16 h-16 rounded-2xl object-cover ">
            @else
                <ion-icon name="school-outline"
                          class="w-16 h-16 p-4 rounded-2xl bg-green-100 dark:bg-gray-800
                                 text-green-600 dark:text-green-300 shadow-lg"></ion-icon>
            @endif
        </div>

        <h1 class="text-xl font-extrabold text-center mt-4 text-white dark:text-green-400">
            Verifikasi OTP
        </h1>

        <p class="text-center text-xs text-white/80 dark:text-gray-300 mt-1 mb-4 flex justify-center items-center gap-1">
            <ion-icon name="logo-whatsapp" class="text-lg text-lime-300 dark:text-green-400"></ion-icon>
            Kode dikirim ke <strong class="font-semibold">{{ $no_hp }}</strong>
        </p>

        {{-- Alerts --}}
        @if (session('status'))
        <div class="text-sm text-green-800 dark:text-green-300 bg-green-100 dark:bg-green-900
                    border border-green-300 dark:border-green-700 rounded-lg p-2 mb-2 text-center">
            {{ session('status') }}
        </div>
        @endif

        @error('otp')
        <div class="text-sm text-red-700 dark:text-red-300 bg-red-100 dark:bg-red-900
                    border border-red-300 dark:border-red-700 rounded-lg p-2 mb-2">
            {{ $message }}
        </div>
        @enderror

        {{-- Form --}}
        <form action="{{ route('ppdb.verify-otp') }}" method="POST" class="space-y-4 mt-3">
            @csrf
            <div class="relative">
                <ion-icon name="lock-closed-outline"
                          class="absolute left-3 top-1/2 -translate-y-1/2 text-green-600 dark:text-green-400"></ion-icon>

                <input type="text" name="otp" maxlength="6"
                       class="w-full pl-10 pr-3 py-3 rounded-xl bg-gray-100 dark:bg-gray-800
                              border border-gray-300 dark:border-gray-700
                              text-center text-lg tracking-[.3em]
                              focus:ring-2 focus:ring-green-500 dark:text-white"
                       placeholder="••••••" required>
            </div>

            <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 dark:bg-green-800
                           dark:hover:bg-green-700 text-white py-3 rounded-xl
                           font-bold shadow-lg hover:shadow-xl transition flex items-center justify-center gap-2">
                <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
                Verifikasi & Masuk
            </button>
        </form>

        {{-- Resend OTP --}}
        <form action="{{ route('ppdb.request-otp') }}" method="POST" class="text-center mt-4">
            @csrf
            <input type="hidden" name="no_hp" value="{{ $no_hp }}">
            <button type="submit" id="resendBtn"
                    class="text-xs font-semibold text-gray-200 underline decoration-dotted
                           disabled:opacity-30 disabled:cursor-not-allowed transition">
                Kirim ulang OTP (30s)
            </button>
        </form>

        {{-- Back To Login --}}
        <div class="mt-3 text-center">
            <a href="{{ route('ppdb.login') }}"
               class="text-[11px] text-gray-200 hover:text-white underline transition">
                Kembali ke Halaman Login
            </a>
        </div>
    </div>


    {{-- Dark Mode Auto Detect --}}
    <script>
        if (localStorage.getItem("theme") === "dark" ||
            window.matchMedia("(prefers-color-scheme: dark)").matches) {
            document.documentElement.classList.add("dark");
        }

        // Countdown resend OTP
        let btn = document.getElementById('resendBtn');
        let time = 30;
        btn.disabled = true;
        let count = setInterval(() => {
            time--;
            btn.innerHTML = "Kirim ulang OTP (" + time + "s)";
            if (time <= 0) {
                clearInterval(count);
                btn.disabled = false;
                btn.innerHTML = "Kirim Ulang OTP";
            }
        }, 1000);
    </script>

</body>
</html>
