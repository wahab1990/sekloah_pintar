<nav class="fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 shadow-2xl rounded-t-3xl px-6 py-3 flex justify-between items-center text-gray-600 dark:text-gray-300 z-50">

    <a href="{{ route('siswa.dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('siswa.dashboard') ? 'text-blue-600' : '' }}">
        <ion-icon name="home-outline" class="text-2xl"></ion-icon>
        <span>Home</span>
    </a>

    <a href="{{ route('siswa.riwayat') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('siswa.riwayat') ? 'text-blue-600' : '' }}">
        <ion-icon name="time-outline" class="text-2xl"></ion-icon>
        <span>Riwayat</span>
    </a>

    {{-- Tombol Tengah --}}
    <div class="relative -mt-12">
        <a href="{{ route('siswa.topup') }}" class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white glow-btn">
            <ion-icon name="wallet-outline" class="text-3xl"></ion-icon>
        </a>
    </div>

    <a href="{{ route('siswa.profil') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('siswa.profil') ? 'text-blue-600' : '' }}">
        <ion-icon name="person-outline" class="text-2xl"></ion-icon>
        <span>Profil</span>
    </a>

    <a href="{{ route('logout') }}" class="flex flex-col items-center text-xs">
        <ion-icon name="log-out-outline" class="text-2xl"></ion-icon>
        <span>Keluar</span>
    </a>
</nav>
