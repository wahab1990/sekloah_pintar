<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | {{ $namaSekolah ?? setting('nama_sekolah') }}</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- Favicon dari logo setting --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/' . setting('logo')) }}">

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.7s ease-in-out;
        }
        .soft-shadow {
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        input:focus {
            border-color: {{ $warnaTema ?? setting('warna_tema', '#2563eb') }};
            box-shadow: 0 0 8px {{ $warnaTema ?? setting('warna_tema', '#2563eb') }}33;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center text-gray-800"
      style="background-color: {{ $warnaTema ?? setting('warna_tema', '#2563eb') }};">

    <div class="bg-white p-8 rounded-2xl soft-shadow w-80 fade-in">
        {{-- Logo & Judul Sekolah --}}
        <div class="text-center mb-6">
            <img src="{{ asset('storage/' . setting('logo')) }}" 
                 class="w-16 h-16 mx-auto mb-3 rounded-full shadow-md object-cover" 
                 alt="Logo Sekolah">
            <h1 class="text-xl font-bold text-gray-800">Login Siswa</h1>
            <p class="text-sm text-gray-500 font-medium">
                {{ $namaSekolah ?? setting('nama_sekolah', 'Sekolah Nurul Bayan') }}
            </p>
        </div>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 mb-3 text-sm rounded-lg border border-red-200">
                <ion-icon name="alert-circle-outline" class="inline text-base mr-1"></ion-icon>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('siswa.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="text-sm text-gray-600 font-semibold">NIS</label>
                <div class="flex items-center border rounded-lg px-3 py-2 mt-1 bg-white">
                    <ion-icon name="person-outline" class="text-gray-400 text-lg mr-2"></ion-icon>
                    <input type="text" name="nis" value="{{ old('nis') }}"
                           class="w-full outline-none text-sm bg-transparent"
                           placeholder="Masukkan NIS" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="text-sm text-gray-600 font-semibold">Password</label>
                <div class="flex items-center border rounded-lg px-3 py-2 mt-1 bg-white">
                    <ion-icon name="lock-closed-outline" class="text-gray-400 text-lg mr-2"></ion-icon>
                    <input type="password" name="password"
                           class="w-full outline-none text-sm bg-transparent"
                           placeholder="••••••" required>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-[{{ $warnaTema ?? setting('warna_tema', '#2563eb') }}]
                       text-white py-2.5 rounded-lg font-semibold tracking-wide
                       hover:opacity-90 active:scale-95 transition-all duration-200">
                Masuk
            </button>
        </form>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-500 mt-6">
            &copy; {{ date('Y') }} {{ setting('nama_sekolah') ?? 'Sekolah Nurul Bayan' }}
        </p>
    </div>
</body>
</html>
