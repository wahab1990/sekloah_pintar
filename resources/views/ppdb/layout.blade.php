<!DOCTYPE html>
<html lang="id" class="dark:bg-gray-900 transition-colors duration-300">

@php
$logoPath = asset('images/default-ppdb.png');

if (!empty($yayasan?->logo)) {
$path = 'storage/' . $yayasan->logo;
if (@file_exists(public_path($path))) {
$logoPath = asset($path);
}
}
@endphp

<head>
    <meta charset="UTF-8">
    <title>{{ $yayasan->nama ?? 'PPDB Online' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: "#16a34a", // Hijau Pesantren
                    }
                }
            }
        }
    </script>

    <!-- Ionicons -->
    <script type="module"
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col text-gray-900 dark:text-gray-100 pb-10">

    <!-- Header -->
<header class="bg-gradient-to-r from-green-600 to-emerald-700 text-white p-4 shadow-lg flex items-center justify-between">

    <div class="flex items-center gap-3">
        {{-- Tombol Kembali jika bukan halaman utama --}}
        @if(!request()->routeIs('ppdb.dashboard'))
        <button onclick="window.history.back()"
            class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-white/20 transition">
            <ion-icon name="arrow-back-outline" class="text-xl"></ion-icon>
        </button>
        @endif

        {{-- Logo --}}
        @if(!empty($yayasan?->logo) && file_exists(public_path('storage/'.$yayasan->logo)))
            <img src="{{ asset('storage/'.$yayasan->logo) }}"
                class="h-10 w-10 rounded-full object-cover shadow">
        @else
            <ion-icon name="school-outline" class="text-3xl"></ion-icon>
        @endif

        <h1 class="font-bold text-base lg:text-lg truncate">
            PPDB — {{ $yayasan->nama ?? 'Sekolah' }}
        </h1>
    </div>

    {{-- Desktop Navigation --}}
<nav class="hidden md:flex items-center gap-6 text-sm font-semibold">

    {{-- Dashboard --}}
    <a href="{{ route('ppdb.dashboard') }}"
        class="flex items-center gap-1.5 px-2 py-1 rounded-lg transition
               {{ request()->routeIs('ppdb.dashboard') 
               ? 'text-gray-700 underline underline-offset-4 decoration-2 decoration-gray-700' 
               : 'hover:text-gray-600' }}">
        <ion-icon name="home-outline" class="text-lg"></ion-icon>
        <span>Dashboard</span>
    </a>

    {{-- Calon Siswa --}}
    <a href="{{ route('siswa.index') }}"
        class="flex items-center gap-1.5 px-2 py-1 rounded-lg transition
               {{ request()->routeIs('siswa*') 
               ? 'text-gray-700 underline underline-offset-4 decoration-2 decoration-gray-700' 
               : 'hover:text-gray-600' }}">
        <ion-icon name="people-outline" class="text-lg"></ion-icon>
        <span>Calon Siswa</span>
    </a>

    {{-- Profil --}}
    <a href="{{ route('ppdb.profil') }}"
        class="flex items-center gap-1.5 px-2 py-1 rounded-lg transition
               {{ request()->routeIs('ppdb.profil*') 
               ? 'text-gray-700 underline underline-offset-4 decoration-2 decoration-gray-700' 
               : 'hover:text-gray-600' }}">
        <ion-icon name="person-circle-outline" class="text-lg"></ion-icon>
        <span>Profil</span>
    </a>

</nav>

    <div class="flex items-center gap-3">

        {{-- Toggle Dark Mode --}}
        <button id="darkToggle"
            class="relative w-7 h-7 flex items-center justify-center hover:text-gray-600 transition">
            <ion-icon name="moon-outline"
                class="absolute w-7 h-7 opacity-100 dark:opacity-0 transition"></ion-icon>
            <ion-icon name="sunny-outline"
                class="absolute w-7 h-7 opacity-0 dark:opacity-100 transition"></ion-icon>
        </button>

        {{-- Logout --}}
        @auth('ppdb')
        <form action="{{ route('ppdb.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-8 h-8 flex items-center justify-center hover:text-red-200 transition">
                <ion-icon name="log-out-outline" class="w-8 h-8"></ion-icon>
            </button>
        </form>
        @endauth

    </div>

</header>

{{-- Bottom Navigation Mobile --}}
@include('ppdb.components.bottom-nav')


    {{-- Content --}}
    <main class="flex-1 px-4 py-5">
        @yield('content')
    </main>

    {{-- Script Toggle Mode --}}
    <script>
        const toggle = document.getElementById('darkToggle');
        const root = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') {
            root.classList.add('dark');
        }

        toggle.addEventListener('click', () => {
            root.classList.toggle('dark');
            localStorage.setItem('theme',
                root.classList.contains('dark') ? 'dark' : 'light'
            );
        });
    </script>

</body>

</html>