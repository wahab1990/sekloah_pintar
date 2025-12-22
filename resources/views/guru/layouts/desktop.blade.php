<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
@php
$logoPath = asset('images/default-favicon.png');
if (!empty($yayasan?->logo)) {
$path = 'storage/' . $yayasan->logo;
if (@file_exists(public_path($path))) {
$logoPath = asset($path);
}
}
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $yayasan->nama ?? 'Portal Guru' }}</title>
    <meta name="description" content="{{ $yayasan->deskripsi ?? 'Portal guru sekolah yayasan' }}">
    <meta name="author" content="{{ $yayasan->nama ?? 'Sekolah Yayasan' }}">
    <link rel="icon" type="image/png" href="{{ $logoPath }}">
    @if($yayasan && $yayasan->warna_tema)
    <meta name="theme-color" content="{{ $yayasan->warna_tema }}">
    @endif

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            light: '#818cf8',
                            DEFAULT: '#4f46e5',
                            dark: '#312e81',
                        },
                    },
                },
            },
        }
    </script>

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <!-- Animasi & Style -->
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in .4s ease-out forwards;
        }

        .nav-link {
            @apply flex items-center gap-1 px-2 py-1 rounded-md hover:bg-white/20 transition;
        }

        .soft-shadow {
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-indigo-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen flex flex-col font-sans text-gray-800 dark:text-gray-100 transition-colors">

    <!-- 🌈 NAVBAR (Desktop Only) -->
    <nav class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-700 text-white px-6 py-3 shadow-lg flex justify-between items-center animate-fade-in">
        <!-- 🏫 Logo & Nama Yayasan -->
        <div class="flex items-center gap-2 font-bold text-lg tracking-wide">
            @if(!empty($yayasan?->logo) && file_exists(public_path('storage/'.$yayasan->logo)))
            <img src="{{ asset('storage/'.$yayasan->logo) }}" class="h-8 w-8 rounded-full object-cover shadow-sm">
            @else
            <ion-icon name="school-outline" class="text-2xl"></ion-icon>
            @endif
            <span>{{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}</span>
        </div>

        <!-- 🖥 Menu Navigasi -->
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'bg-white/20 font-semibold' : '' }}">
                <ion-icon name="home-outline"></ion-icon> Dashboard
            </a>

            @if(Route::has('guru.nilai'))
            <a href="{{ route('guru.nilai') }}" class="nav-link {{ request()->routeIs('guru.nilai') ? 'bg-white/20 font-semibold' : '' }}">
                <ion-icon name="document-text-outline"></ion-icon> Nilai
            </a>
            @endif

            @if(Route::has('guru.kokurikuler'))
            <a href="{{ route('guru.kokurikuler') }}" class="nav-link {{ request()->routeIs('guru.kokurikuler') ? 'bg-white/20 font-semibold' : '' }}">
                <ion-icon name="sparkles-outline"></ion-icon> Ko-Kurikuler
            </a>
            @endif

            @if(Route::has('guru.nilai.ekskul'))
            <a href="{{ route('guru.nilai.ekskul') }}" class="nav-link {{ request()->routeIs('guru.nilai.ekskul') ? 'bg-white/20 font-semibold' : '' }}">
                <ion-icon name="football-outline"></ion-icon> Ekskul
            </a>
            @endif

            @if(Route::has('guru.wali'))
            <a href="{{ route('guru.wali') }}" class="nav-link {{ request()->routeIs('guru.wali') ? 'bg-white/20 font-semibold' : '' }}">
                <ion-icon name="clipboard-outline"></ion-icon> Wali Kelas
            </a>
            @endif
        </div>

        <!-- 👤 Profil, Logout & Dark Mode -->
        <div class="flex items-center gap-4">
            <div class="hidden sm:flex flex-col text-right leading-tight">
                <span class="text-sm font-medium">{{ session('guru_nama') ?? 'Guru' }}</span>
                <span class="text-xs opacity-80">{{ session('guru_jabatan') ?? 'User' }}</span>
            </div>
            <!-- Tombol Dark Mode -->
            <button id="darkToggle1" type="button" class="relative w-6 h-6 flex items-center justify-center">
                <ion-icon name="moon-outline" class="absolute inset-0 w-6 h-6 opacity-100 dark:opacity-0 transition"></ion-icon>
                <ion-icon name="sunny-outline" class="absolute inset-0 w-6 h-6 opacity-0 dark:opacity-100 transition"></ion-icon>
            </button>
            <!-- Tombol Logout -->
            <button onclick="window.location='{{ route('guru.logout') }}'"
                class="relative w-8 h-8 flex items-center justify-center hover:opacity-80 transition"
                title="Keluar">
                <ion-icon name="log-out-outline" class="text-3xl"></ion-icon>
            </button>
        </div>
    </nav>

    <!-- 📄 KONTEN UTAMA -->
    <main class="flex-1 w-full max-w-6xl mx-auto mt-6 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm soft-shadow rounded-2xl p-6 animate-fade-in transition">
        @yield('content')
    </main>

    <!-- ⚙️ FOOTER -->
    <footer class="text-center py-5 text-sm text-gray-500 dark:text-gray-400 mt-10 border-t border-gray-200 dark:border-gray-700">
        <p>
            © {{ date('Y') }}
            <span class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}</span><br>
            <span class="text-xs">Dikelola oleh Sistem e-Rapor Kurikulum Merdeka</span>
        </p>
    </footer>

    <!-- 📜 SCRIPT -->
    <script>
        // 🌙 Dark Mode
        document.addEventListener("DOMContentLoaded", () => {
            const html = document.documentElement;
            const toggleBtn = document.getElementById('darkToggle1');

            // set awal
            if (localStorage.getItem('theme') === 'dark') html.classList.add('dark');

            // toggle klik
            toggleBtn?.addEventListener('click', () => {
                html.classList.toggle('dark');
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            });
        });
    </script>
</body>

</html>