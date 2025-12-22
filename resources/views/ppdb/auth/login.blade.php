<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @php
        $yayasan = \App\Models\Yayasan::first();

        $appName = $yayasan->nama ?? 'PPDB Sekolah';
        $appDesc = $yayasan->motto ?? 'Portal PPDB Resmi Sekolah';
        $logo = $yayasan?->logo ? asset('storage/'.$yayasan->logo) : asset('images/favicon.png');
        $theme = $yayasan->warna_tema ?? '#16a34a'; // Default Hijau
    @endphp

    <meta charset="UTF-8">
    <title>{{ $appName }} — Login PPDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO --}}
    <meta name="description" content="{{ $appDesc }}">
    <meta name="author" content="{{ $appName }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ $logo }}">

    {{-- Android Chrome Color --}}
    <meta name="theme-color" content="{{ $theme }}">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    {{-- Icons --}}
    <script type="module"
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body
    class="min-h-screen flex items-center justify-center px-5 py-8 text-gray-900 dark:text-gray-100 transition
           bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600
           dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">

    <div class="w-full max-w-md bg-white/90 dark:bg-gray-900/90 backdrop-blur-xl shadow-2xl
                rounded-3xl p-8 border border-white/30 dark:border-gray-700 animate-fadeIn">

        {{-- LOGO --}}
        <div class="flex justify-center mb-4">
            @if($yayasan?->logo && file_exists(public_path('storage/'.$yayasan->logo)))
                <img src="{{ asset('storage/'.$yayasan->logo) }}"
                    class="w-16 h-16 rounded-2xl ">
            @else
                <div class="w-16 h-16 bg-green-200 dark:bg-green-900 text-green-700 dark:text-green-400
                            flex items-center justify-center rounded-2xl shadow-md">
                    <ion-icon name="school-outline" class="text-4xl"></ion-icon>
                </div>
            @endif
        </div>

        {{-- TITLE --}}
        <h1 class="text-xl font-extrabold text-center text-green-700 dark:text-green-400 tracking-wide">
            {{ $appName }}
        </h1>

        <p class="text-center text-xs text-gray-600 dark:text-gray-400 mt-1">
            Masukkan nomor WhatsApp untuk menerima OTP
        </p>

        {{-- SUCCESS --}}
        @if (session('status'))
            <div
                class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 text-sm
                       border-l-4 border-green-600 rounded-lg p-2 mt-4 flex items-center gap-1">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
                {{ session('status') }}
            </div>
        @endif

        {{-- ERROR --}}
        @error('no_hp')
            <div
                class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 text-sm
                       border-l-4 border-red-600 rounded-lg p-2 mt-4 flex items-center gap-1">
                <ion-icon name="alert-circle-outline"></ion-icon>
                {{ $message }}
            </div>
        @enderror

        {{-- FORM --}}
        <form method="POST" action="{{ route('ppdb.request-otp') }}" class="mt-6 space-y-4">
            @csrf

            <div class="relative">
                <label class="text-xs font-semibold flex items-center gap-1 mb-1">
                    <ion-icon name="logo-whatsapp" class="text-green-600"></ion-icon>
                    Nomor WhatsApp
                </label>

                <ion-icon name="call-outline"
                    class="absolute left-3 bottom-3 text-gray-500 dark:text-gray-400 text-lg"></ion-icon>

                <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                    class="w-full p-3 pl-11 bg-gray-100 dark:bg-gray-800 border
                           border-gray-300 dark:border-gray-700 rounded-xl text-sm 
                           focus:ring-2 focus:ring-green-600 dark:text-white outline-none transition"
                    required>
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:to-green-700
                       dark:from-green-700 dark:to-green-800 text-white py-2.5 rounded-xl font-bold text-sm
                       shadow-lg hover:shadow-xl transition active:scale-95 flex items-center justify-center gap-2">
                <ion-icon name="send-outline"></ion-icon>
                Kirim Kode OTP
            </button>
        </form>

        {{-- FOOTER --}}
        <footer class="text-center mt-6">
            <p class="text-[11px] flex justify-center items-center gap-1 text-gray-500 dark:text-gray-400">
                <ion-icon name="lock-closed-outline"></ion-icon>
                © {{ date('Y') }} {{ $appName }} — PPDB Online
            </p>
        </footer>
    </div>

    {{-- ANIMASI --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px) }
            to { opacity: 1; transform: translateY(0) }
        }
        .animate-fadeIn {
            animation: fadeIn .6s ease-out;
        }
    </style>

    {{-- AUTO DARK MODE --}}
    <script>
        if (localStorage.getItem("theme") === "dark" ||
            window.matchMedia("(prefers-color-scheme: dark)").matches) {
            document.documentElement.classList.add("dark");
        }
    </script>

</body>

</html>
