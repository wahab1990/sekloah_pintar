<header class="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-b-3xl shadow-md">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-lg font-bold">Halo, {{ Auth::user()->nama ?? 'Siswa' }} 👋</h1>
            <p class="text-sm opacity-80">Selamat datang di Kantin Sekolah</p>
        </div>
        <div class="bg-white p-1 rounded-full shadow-md">
            <img src="{{ asset('images/avatar.png') }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
        </div>
    </div>

    <div class="mt-4 bg-white bg-opacity-20 p-3 rounded-xl text-center">
        <p class="text-sm">Saldo Kamu</p>
        <h2 class="text-2xl font-bold">Rp {{ number_format(Auth::user()->saldo ?? 0, 0, ',', '.') }}</h2>
    </div>
</header>
