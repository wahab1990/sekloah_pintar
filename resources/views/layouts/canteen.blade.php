<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    @php
    // Default logo
    $logoPath = asset('images/default-favicon.png');

    if (!empty($yayasan?->logo)) {
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($yayasan->logo)) {
    $logoPath = asset('storage/' . $yayasan->logo);
    }
    }

    // Warna tema (fallback hijau)
    $warnaTema = $yayasan->warna_tema ?? '#16a34a';
    @endphp

    <meta charset="UTF-8">
    <title>{{ $yayasan->nama ?? 'Kantin Sekolah' }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ $logoPath }}">
    <meta name="theme-color" content="{{ $warnaTema }}">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        theme: "{{ $warnaTema }}",
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"]
                    },
                }
            }
        }
    </script>

    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- Animasi --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>

<body class="min-h-screen flex flex-col bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">

    {{-- NAVBAR --}}
    <header class="bg-[{{ $warnaTema }}] text-white sticky top-0 z-50 shadow-lg">

        <div class="max-w-screen-xl mx-auto flex justify-between items-center px-4 py-3 md:px-8">

            {{-- Logo + Nama --}}
            <a href="{{ route('kantin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ $logoPath }}" alt="Logo"
                    class="h-9 w-9 rounded-full object-cover ring-2 ring-white shadow">
                <span class="font-bold text-base md:text-lg tracking-wide">
                    {{ $yayasan->nama ?? 'Kantin Sekolah' }}
                </span>
            </a>

            {{-- DESKTOP NAV --}}
            <nav class="hidden md:flex gap-6 font-medium items-center">

                <a href="{{ route('kantin.dashboard') }}"
                    class="flex items-center gap-2 hover:text-yellow-300 transition duration-200">
                    <ion-icon name="home-outline"></ion-icon> Dashboard
                </a>
                {{-- MASTER DATA (Hanya Manager) --}}
                @php
                $isManager = auth('kantin')->user()->jabatan === 'manager';
                @endphp

                @if($isManager)
                <div class="relative group">
                    <button class="flex items-center gap-2 hover:text-yellow-300 transition">
                        <ion-icon name="folder-outline"></ion-icon>
                        Master Data
                        <ion-icon name="chevron-down-outline"
                            class="text-xs transition-transform duration-200 group-hover:rotate-180"></ion-icon>
                    </button>

                    {{-- Dropdown --}}
                    <div class="absolute left-0 w-48 py-1 rounded-xl shadow-xl z-50
        mt-0 -translate-y-1
        opacity-0 invisible group-hover:opacity-100 group-hover:visible
        transition-all duration-200
        pointer-events-none group-hover:pointer-events-auto
        bg-white/95 dark:bg-gray-800/95
        border border-gray-300 dark:border-gray-700 backdrop-blur-md">

                        <a href="{{ route('kantin.barang.index') }}"
                            class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-gray-200
               hover:bg-[{{ $warnaTema }}]/10 dark:hover:bg-[{{ $warnaTema }}]/20
               rounded-md transition">
                            <ion-icon name="cube-outline"></ion-icon> Data Barang
                        </a>

                        <a href="{{ route('kantin.staff.index') }}"
                            class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-gray-200
               hover:bg-[{{ $warnaTema }}]/10 dark:hover:bg-[{{ $warnaTema }}]/20
               rounded-md transition">
                            <ion-icon name="people-outline"></ion-icon> Data Staff
                        </a>
                    </div>
                </div>
                @endif

                <a href="{{ route('kantin.transaksi.index') }}"
                    class="flex items-center gap-2 hover:text-yellow-300 transition duration-200">
                    <ion-icon name="cash-outline"></ion-icon> Transaksi
                </a>
                @if($isManager)
                <a href="{{ route('kantin.transaksi.history') }}"
                    class="flex items-center gap-2 hover:text-yellow-300 transition duration-200">
                    <ion-icon name="receipt-outline"></ion-icon> Riwayat
                </a>

                <a href="{{ route('kantin.transaksi.report') }}"
                    class="flex items-center gap-2 hover:text-yellow-300 transition duration-200">
                    <ion-icon name="stats-chart-outline"></ion-icon> Laporan
                </a>
                @endif
                {{-- DARK MODE --}}
                <button id="dark-toggle"
                    class="p-2 rounded-lg bg-black/20 dark:bg-white/10 hover:bg-white/20 dark:hover:bg-gray-600
                       transition shadow flex items-center justify-center">
                    <ion-icon id="icon-moon" name="moon-outline" class="text-xl"></ion-icon>
                    <ion-icon id="icon-sun" name="sunny-outline" class="text-xl text-yellow-400 hidden"></ion-icon>
                </button>

                {{-- LOGOUT --}}
                <form action="{{ route('kantin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg shadow transition">
                        <ion-icon name="log-out-outline"></ion-icon> Logout
                    </button>
                </form>
            </nav>

            {{-- MOBILE MENU TOGGLE --}}
            <button id="menu-toggle" class="md:hidden focus:outline-none">
                <ion-icon name="menu-outline" class="text-3xl"></ion-icon>
            </button>
        </div>

        {{-- MOBILE MENU (SOLID, NO TRANSPARENT) --}}
        <div id="mobile-menu"
            class="hidden fixed inset-0 bg-[{{ $warnaTema }}] text-white z-50 flex flex-col animate__animated animate__fadeIn">

            <div class="flex items-center justify-between px-6 py-4 shadow-md bg-[{{ $warnaTema }}]">
                <h2 class="text-lg font-semibold flex items-center gap-2">
                    <ion-icon name="restaurant-outline" class="text-2xl"></ion-icon> Menu
                </h2>
                <button id="menu-close" class="text-3xl hover:text-yellow-300 transition">
                    <ion-icon name="close-outline"></ion-icon>
                </button>
            </div>

            <nav class="flex-1 flex flex-col gap-1 px-6 py-4 text-lg font-semibold">

                <a href="{{ route('kantin.dashboard') }}" class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="home-outline" class="text-2xl"></ion-icon> Dashboard
                </a>

                <a href="{{ route('kantin.transaksi.index') }}" class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="cash-outline" class="text-2xl"></ion-icon> Transaksi
                </a>
                @if($isManager)
                <a href="{{ route('kantin.transaksi.history') }}" class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="receipt-outline" class="text-2xl"></ion-icon> Riwayat
                </a>

                <a href="{{ route('kantin.transaksi.report') }}" class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="stats-chart-outline" class="text-2xl"></ion-icon> Laporan
                </a>

                {{-- Master Data (Mobile) hanya untuk Manager --}}

                <a href="{{ route('kantin.barang.index') }}"
                    class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="cube-outline" class="text-2xl"></ion-icon> Data Barang
                </a>

                <a href="{{ route('kantin.staff.index') }}"
                    class="flex items-center gap-3 py-3 px-4 rounded hover:bg-black/20">
                    <ion-icon name="people-outline" class="text-2xl"></ion-icon> Data Staff
                </a>
                @endif

            </nav>

            <div class="px-6 py-4 border-t border-white/30 space-y-3">

                <button id="dark-toggle-mobile"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-white/20 hover:bg-white/30 transition">
                    <ion-icon name="moon-outline" class="text-xl"></ion-icon> Dark Mode
                </button>

                <form action="{{ route('kantin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-red-500 hover:bg-red-600 transition">
                        <ion-icon name="log-out-outline" class="text-xl"></ion-icon> Logout
                    </button>
                </form>
            </div>
        </div>

    </header>



    {{-- Konten --}}
    <main class="flex-1 py-6 px-4 md:px-8 max-w-screen-xl mx-auto w-full animate__animated animate__fadeIn">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-100 dark:bg-gray-800 text-center py-6 mt-auto text-gray-600 dark:text-gray-400">
        {{-- Nama Sekolah --}}
        <p class="font-bold text-primary-dark dark:text-primary-light text-sm md:text-sm">
            &copy; {{ date('Y') }} {{ $yayasan->nama ?? 'Kantin Sekolah' }}
        </p>

        {{-- Info Kontak Responsif --}}
        <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-center sm:gap-2 text-xs md:text-xs">
            <span class="flex items-center justify-center gap-1">
                <ion-icon name="location-outline"></ion-icon>
                <span>{{ $yayasan->alamat ?? '-' }}</span>
            </span>

            {{-- Separator hanya tampil di layar >= sm --}}
            <span class="hidden sm:inline text-gray-400">|</span>

            <span class="flex items-center justify-center gap-1">
                <ion-icon name="call-outline"></ion-icon>
                <span>{{ $yayasan->telepon ?? '-' }}</span>
            </span>

            <span class="hidden sm:inline text-gray-400">|</span>

            <span class="flex items-center justify-center gap-1">
                <ion-icon name="mail-outline"></ion-icon>
                <span>{{ $yayasan->email ?? '-' }}</span>
            </span>
        </div>
    </footer>



    {{-- Script --}}
    <script>
        const html = document.documentElement;
        const toggleBtn = document.getElementById('dark-toggle');
        const iconMoon = document.getElementById('icon-moon');
        const iconSun = document.getElementById('icon-sun');

        function applyTheme(dark) {
            if (dark) {
                html.classList.add('dark');
                localStorage.theme = 'dark';
                iconMoon.classList.add('hidden');
                iconSun.classList.remove('hidden');
            } else {
                html.classList.remove('dark');
                localStorage.theme = 'light';
                iconSun.classList.add('hidden');
                iconMoon.classList.remove('hidden');
            }
        }

        // load preferensi awal
        applyTheme(localStorage.theme === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches));

        toggleBtn.addEventListener('click', () => {
            applyTheme(!html.classList.contains('dark'));
        });
        document.getElementById('dark-toggle-mobile').addEventListener('click', () => {
            applyTheme(!html.classList.contains('dark'));
        });

        // Mobile menu
        document.getElementById('menu-toggle').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        document.getElementById('menu-close').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.add('hidden');
        });
    </script>
</body>

</html>