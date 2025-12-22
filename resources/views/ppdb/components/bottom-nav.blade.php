<!-- Bottom Navigation (Mobile Only) -->
<nav class="fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 
            shadow-2xl rounded-t-2xl px-6 py-2 flex justify-between 
            items-center text-xs z-50 block sm:hidden">

    <a href="{{ route('ppdb.dashboard') }}"
        class="flex flex-col items-center {{ request()->routeIs('ppdb.dashboard') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <ion-icon name="home-outline" class="text-2xl"></ion-icon>
        <span class="mt-1">Beranda</span>
    </a>

    <a href="{{ route('siswa.index') }}"
        class="flex flex-col items-center {{ request()->routeIs('siswa.*') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <ion-icon name="people-outline" class="text-2xl"></ion-icon>
        <span class="mt-1">Daftar</span>
    </a>

    <div class="relative -mt-10 pointer-events-none">
        <a href="{{ route('ppdb.siswa.create') }}"
            class="pointer-events-auto w-16 h-16 flex items-center justify-center bg-gradient-to-r from-green-600 to-emerald-600 text-white 
                   rounded-full shadow-lg hover:scale-110 transition">
            <ion-icon name="add-circle-outline" class="text-4xl"></ion-icon>
        </a>
    </div>

    <a href="{{ route('ppdb.profil') }}"
        class="flex flex-col items-center {{ request()->routeIs('ppdb.profil*') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <ion-icon name="person-outline" class="text-2xl"></ion-icon>
        <span class="mt-1">Profil</span>
    </a>

    <form action="{{ route('ppdb.logout') }}" method="POST"
        class="flex flex-col items-center text-gray-500 dark:text-gray-300 hover:text-red-600">
        @csrf
        <button type="submit" class="flex flex-col items-center">
            <ion-icon name="log-out-outline" class="text-2xl"></ion-icon>
            <span class="mt-1 text-xs font-medium">Logout</span>
        </button>
    </form>

</nav>