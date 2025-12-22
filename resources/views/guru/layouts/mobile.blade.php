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
    <title>{{ $yayasan->nama ?? 'Portal Guru' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col pb-20 text-gray-900 dark:text-gray-100">

    <!-- Navbar -->
    <header class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
            @if(url()->previous() !== url()->current())
            <button onclick="window.history.back()" class="w-8 h-8 flex justify-center items-center rounded-full hover:bg-white/20 transition">
                <ion-icon name="arrow-back-outline" class="text-2xl"></ion-icon>
            </button>
            @endif

            @if(!empty($yayasan?->logo) && file_exists(public_path('storage/'.$yayasan->logo)))
            <img src="{{ asset('storage/'.$yayasan->logo) }}" class="h-10 w-10 rounded-full object-cover shadow-md">
            @else
            <ion-icon name="school-outline" class="text-3xl"></ion-icon>
            @endif
            <h1 class="text-lg font-bold truncate">{{ $yayasan->nama ?? 'Portal Guru' }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <button id="darkToggle" type="button" class="relative w-6 h-6">
                <ion-icon name="moon-outline" class="absolute inset-0 w-6 h-6 opacity-100 dark:opacity-0 transition"></ion-icon>
                <ion-icon name="sunny-outline" class="absolute inset-0 w-6 h-6 opacity-0 dark:opacity-100 transition"></ion-icon>
            </button>

            <button onclick="window.location='{{ route('guru.logout') }}'"
                class="relative w-8 h-8 flex items-center justify-center hover:opacity-80 transition"
                title="Keluar">
                <ion-icon name="log-out-outline" class="text-3xl"></ion-icon>
            </button>

        </div>
    </header>

    <!-- Konten -->
    <main class="flex-1 overflow-y-auto">
        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 shadow-2xl rounded-t-2xl px-6 py-2 flex justify-between items-center text-xs z-50">

        <a href="#" class="flex flex-col items-center {{ request()->routeIs('guru.dashboard') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="home-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Home</span>
        </a>

        <a href="#" class="flex flex-col items-center {{ request()->routeIs('guru.kelas*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="people-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Kelas</span>
        </a>

        <div class="relative -mt-10 pointer-events-none">
            <a href="{{ route('guru.absensi') }}" class="pointer-events-auto w-16 h-16 flex items-center justify-center bg-gradient-to-r from-indigo-500 via-purple-500 to-purple-500 text-white rounded-full shadow-lg hover:scale-110 transition">
                <ion-icon name="finger-print-outline" class="text-4xl"></ion-icon>
            </a>
        </div>

        <a href="#" class="flex flex-col items-center {{ request()->routeIs('guru.absensi*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="calendar-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Absensi</span>
        </a>

        <a href="#" class="flex flex-col items-center {{ request()->routeIs('guru.profil*') ? 'text-indigo-500' : 'text-gray-500 dark:text-gray-300' }}">
            <ion-icon name="person-outline" class="text-2xl"></ion-icon>
            <span class="mt-1">Profil</span>
        </a>

    </nav>

    <script>
        const toggleBtn = document.getElementById('darkToggle');
        const html = document.documentElement;
        if (localStorage.getItem('theme') === 'dark') html.classList.add('dark');
        toggleBtn.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
</body>

</html>