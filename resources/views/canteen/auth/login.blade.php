<!DOCTYPE html>
<html lang="id">


<head>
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

    <link rel="icon" type="image/png" href="{{ $logoPath }}">

    <meta charset="UTF-8">
    <title>Login eKantin - {{ $yayasan->nama ?? 'Kantin Sekolah' }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="{{ $yayasan->deskripsi ?? 'Kantin sekolah dengan sistem pembayaran digital' }}">
    <meta name="author" content="{{ $yayasan->nama ?? 'Kantin Sekolah' }}">

    <link rel="icon" type="image/png" href="{{ $logoPath }}">

    @if($yayasan && $yayasan->warna_tema)
    <meta name="theme-color" content="{{ $yayasan->warna_tema }}">
    @endif

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- Custom theme --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#16a34a',
                            dark: '#15803d',
                            light: '#22c55e',
                        },
                    },
                },
            },
        }
    </script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-400 to-green-600 p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-green-100 animate-fadeIn">
        {{-- Header --}}
        <div class="text-center mb-6">
            <div class="flex justify-center mb-3">
                <span class="bg-green-50 text-green-600 p-3 rounded-full shadow-sm">
                    <ion-icon name="fast-food-outline" class="text-3xl"></ion-icon>
                </span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Login eKantin</h1>
            <p class="text-gray-500 text-sm">Masuk untuk mengelola transaksi & laporan</p>
        </div>

        {{-- Flash success --}}
        @if (session('success'))
        <div class="flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm mb-4">
            <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Error / Session expired --}}
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('kantin.login.post') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <div class="flex items-center border border-gray-300 rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-green-500">
                    <ion-icon name="mail-outline" class="text-gray-400 text-xl mr-2"></ion-icon>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-transparent outline-none py-2 text-gray-700 placeholder-gray-400"
                        placeholder="contoh@email.com">
                </div>
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <div class="flex items-center border border-gray-300 rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-green-500">
                    <ion-icon name="lock-closed-outline" class="text-gray-400 text-xl mr-2"></ion-icon>
                    <input type="password" name="password" required
                        class="w-full bg-transparent outline-none py-2 text-gray-700 placeholder-gray-400"
                        placeholder="••••••••">
                </div>
            </div>

            {{-- Remember Me & Lupa Password --}}
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span class="text-gray-600">Ingat saya</span>
                </label>
                <a href="#" class="text-green-600 hover:underline font-medium">Lupa password?</a>
            </div>

            {{-- Tombol Submit --}}
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-lg shadow-lg flex items-center justify-center gap-2 transition-all duration-300">
                <ion-icon name="log-in-outline" class="text-lg"></ion-icon>
                Masuk Sekarang
            </button>
        </form>

        {{-- Footer --}}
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