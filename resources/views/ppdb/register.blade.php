<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Wali PPDB</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</head>
<body class="bg-gray-100">

<div class="max-w-md mx-auto mt-20 bg-white rounded-xl shadow-xl p-8">
    
    <!-- Title -->
    <h2 class="text-2xl font-bold text-center text-green-700 drop-shadow">
        Daftar Akun Wali PPDB
    </h2>

    <p class="text-center text-gray-600 text-sm mt-1">
        Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}
    </p>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-3 py-2 rounded text-sm mt-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-3 py-2 rounded text-sm mt-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('ppdb.register') }}" class="mt-6">
        @csrf

        <!-- Nama -->
        <label class="text-sm font-medium text-gray-700">Nama Wali</label>
        <div class="relative mt-1">
            <ion-icon name="person-outline" class="absolute left-3 top-3 text-gray-500 text-lg"></ion-icon>
            <input type="text" name="nama" value="{{ old('nama') }}"
                class="pl-10 w-full border rounded-lg px-3 py-2 focus:ring-green-500 focus:border-green-500"
                required autofocus>
        </div>
        @error('nama')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror


        <!-- Nomor HP -->
        <div class="mt-4">
            <label class="text-sm font-medium text-gray-700">Nomor WhatsApp</label>
            <div class="relative mt-1">
                <ion-icon name="call-outline" class="absolute left-3 top-3 text-gray-500 text-lg"></ion-icon>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                    placeholder="08xxxxxxxxxx"
                    class="pl-10 w-full border rounded-lg px-3 py-2 focus:ring-green-500 focus:border-green-500"
                    required>
            </div>
            @error('no_hp')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg mt-6 transition active:scale-95">
            <ion-icon name="paper-plane-outline"></ion-icon>
            Daftar & Kirim OTP
        </button>

        <p class="text-center text-sm mt-4 text-gray-700">
            Sudah punya akun?
            <a href="{{ route('ppdb.login') }}" class="text-green-600 font-semibold hover:underline">
                Masuk
            </a>
        </p>

    </form>

</div>

</body>
</html>
