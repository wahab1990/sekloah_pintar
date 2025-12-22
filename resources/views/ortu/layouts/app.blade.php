<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
@php
// Default jika logo tidak ada
$logoPath = asset('images/default-favicon.png');

if (!empty($yayasan?->logo)) {
$path = 'storage/' . $yayasan->logo;

// Pakai @file_exists agar tidak memicu error saat hosting tertentu
if (@file_exists(public_path($path))) {
$logoPath = asset($path);
}
}
@endphp

<head>

    <meta charset="UTF-8">
    <title>{{ $yayasan->nama ?? 'Kantin Sekolah' }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="{{ $yayasan->deskripsi ?? 'Kantin sekolah dengan sistem pembayaran digital' }}">
    <meta name="author" content="{{ $yayasan->nama ?? 'Kantin Sekolah' }}">

    <link rel="icon" type="image/png" href="{{ $logoPath }}">

    @if($yayasan && $yayasan->warna_tema)
    <meta name="theme-color" content="{{ $yayasan->warna_tema }}">
    @endif

    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            light: '#fbbf24',
                            DEFAULT: '#f97316',
                            dark: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>



    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col pb-20 text-gray-900 dark:text-gray-100">

    <!-- Navbar Atas -->
    <header class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 flex justify-between items-center text-white">
        <div class="flex items-center gap-3">
            {{-- 🔙 Tombol Kembali --}}
            @if(url()->previous() !== url()->current())
            <button onclick="window.history.back()"
                class="flex items-center justify-center w-8 h-8 rounded-full hover:bg-white/20 transition"
                title="Kembali">
                <ion-icon name="arrow-back-outline" class="text-2xl"></ion-icon>
            </button>
            @endif
            @if(!empty($yayasan?->logo) && file_exists(public_path('storage/'.$yayasan->logo)))
            <img src="{{ asset('storage/'.$yayasan->logo) }}"
                class="h-10 w-10 rounded-full object-cover shadow-md">
            @else
            <ion-icon name="school-outline" class="text-3xl"></ion-icon>
            @endif
            <h1 class="text-lg font-bold truncate">{{ $yayasan->nama ?? 'Kantin Sekolah' }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <!-- Toggle Dark Mode -->
            <button id="darkToggle" type="button" class="relative w-6 h-6">
                <ion-icon name="moon-outline" class="absolute inset-0 w-6 h-6 opacity-100 dark:opacity-0 transition"></ion-icon>
                <ion-icon name="sunny-outline" class="absolute inset-0 w-6 h-6 opacity-0 dark:opacity-100 transition"></ion-icon>
            </button>

            <!-- Logout -->
            <form method="POST" action="{{ route('ortu.logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-1 text-sm font-semibold hover:text-red-200 transition">
                    <ion-icon name="log-out-outline" class="text-2xl"></ion-icon>
                </button>
            </form>
        </div>
    </header>

    <!-- Konten -->
    <main class="flex-1 overflow-y-auto">
        {{-- Komponen Pilih Anak --}}
        @if(isset($daftarSiswa))
        @include('ortu.components.pilih-anak')
        @endif

        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 shadow-2xl rounded-t-2xl px-6 py-2 flex justify-between items-center text-xs z-50">

        <a href="{{ route('ortu.dashboard') }}"
            class="flex flex-col items-center {{ request()->routeIs('ortu.dashboard') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="home-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Home</span>
        </a>

        <a href="{{ route('ortu.riwayat') }}"
            class="flex flex-col items-center {{ request()->routeIs('ortu.riwayat*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="time-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Riwayat</span>
        </a>

        <div class="relative -mt-10 pointer-events-none">
            <a href="{{ route('ortu.topup') }}"
                class="pointer-events-auto w-16 h-16 flex items-center justify-center bg-gradient-to-r from-indigo-500 via-purple-500 to-purple-500 text-white rounded-full shadow-lg hover:scale-110 transition">
                <ion-icon name="add-circle-outline" class="text-4xl"></ion-icon>
            </a>
        </div>

        <a href="{{ route('ortu.tagihan.index') }}"
            class="flex flex-col items-center {{ request()->routeIs('ortu.tagihan*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="wallet-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Taguhan</span>
        </a>

        <a href="{{ route('ortu.profil') }}"
            class="flex flex-col items-center {{ request()->routeIs('ortu.profil*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="person-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Profil</span>
        </a>

    </nav>


    @stack('scripts')

    <script>
        const toggleBtn = document.getElementById('darkToggle');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') html.classList.add('dark');

        toggleBtn.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>