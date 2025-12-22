<!DOCTYPE html>
<html lang="id">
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
    <title>Login Orang Tua - {{ $yayasan->nama ?? 'Kantin Sekolah' }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="{{ $yayasan->deskripsi ?? 'Kantin sekolah dengan sistem pembayaran digital' }}">
    <meta name="author" content="{{ $yayasan->nama ?? 'Kantin Sekolah' }}">

    <link rel="icon" type="image/png" href="{{ $logoPath }}">

    @if($yayasan && $yayasan->warna_tema)
    <meta name="theme-color" content="{{ $yayasan->warna_tema }}">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-400 via-blue-500 to-purple-500 p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 relative overflow-hidden">

        <!-- Ornamen background -->
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-indigo-200 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute -bottom-12 -left-12 w-40 h-40 bg-purple-200 rounded-full blur-3xl opacity-50"></div>

        <!-- Header -->
        <div class="text-center mb-8 relative z-10">
            <div class="flex justify-center">
                <div class="bg-indigo-100 p-5 rounded-full shadow-inner ring-4 ring-indigo-300/30">
                    @if(!empty($yayasan?->logo) && file_exists(public_path('storage/'.$yayasan->logo)))
                    <img src="{{ asset('storage/'.$yayasan->logo) }}"
                        alt="Logo Sekolah" class="h-16 w-16 rounded-full object-cover">
                    @else
                    <ion-icon name="people-circle-outline" class="text-indigo-500 text-6xl"></ion-icon>
                    @endif
                </div>
            </div>
            <h2 class="text-3xl font-extrabold mt-5 text-gray-800 tracking-tight">
                {{ $yayasan->nama ?? 'Kantin Sekolah' }}
            </h2>
            <p class="text-gray-500 text-sm">Login Orang Tua</p>
        </div>

        <!-- Form Login -->
        <form action="{{ route('ortu.login.submit') }}" method="POST" class="space-y-6 relative z-20">
            @csrf

            {{-- Login (Email / No HP) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700">Email atau No HP</label>
                <div class="relative mt-1">
                    <ion-icon name="call-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-indigo-500"></ion-icon>
                    <input type="text" name="login" value="{{ old('login') }}"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 shadow-inner focus:ring-2 focus:ring-indigo-500"
                        placeholder="contoh: 081xxx atau email@gmail.com" required autofocus>
                </div>
                @error('login') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700">Password</label>
                <div class="relative mt-1">
                    <ion-icon name="lock-closed-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-indigo-500"></ion-icon>
                    <input type="password" id="password" name="password"
                        class="w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 shadow-inner focus:ring-2 focus:ring-indigo-500"
                        placeholder="Masukkan password" required>
                    <button type="button" onclick="togglePassword()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-600">
                        <ion-icon id="eye" name="eye-off-outline"></ion-icon>
                    </button>
                </div>
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Button --}}
            <button type="submit"
                class="w-full py-3 bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500 text-white font-bold rounded-xl shadow-lg hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                <ion-icon name="log-in-outline" class="text-xl"></ion-icon>
                Login
            </button>

        </form>

        <!-- Pesan Error -->
        @if(session('error'))
        <div class="mt-6 p-3 bg-red-100 text-red-600 rounded-xl text-center text-sm font-medium relative z-10">
            {{ session('error') }}
        </div>
        @endif

        <!-- Footer -->
        <p class="mt-8 text-center text-gray-400 text-xs relative z-10">
            © {{ date('Y') }}
            {{ $setting->nama_sekolah ?? 'Kantin Sekolah' }} —
            Dibuat oleh
            <a href="https://rumahaplikasi.id"
                target="_blank"
                rel="noopener noreferrer"
                class="text-green-600 hover:text-green-700 font-medium transition">
                rumahaplikasi.id
            </a>
        </p>

    </div>
    @if(session('session_expired'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: 'Sesi Berakhir',
            text: 'Sesi kamu telah habis. Silakan login kembali untuk melanjutkan.',
            icon: 'info',
            confirmButtonText: 'OK',
            confirmButtonColor: '#6366f1',
        });
    </script>
    @endif

</body>

</html>