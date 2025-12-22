<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Halaman Siswa' }} | {{ $namaSekolah ?? 'Sekolah' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/' . ($setting->logo ?? 'favicon.png')) }}">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] {
            display: none !important
        }
    </style>


    {{-- Custom Style --}}
    <style>
        :root {
            --warna-tema: {{$yayasan->warna_tema ?? '#2563eb'}};
        }

        body {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            color: #1e293b;
            font-family: 'Inter', sans-serif;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.4s ease-in-out;
        }

        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col text-gray-800">

    {{-- ============================= --}}
    {{-- 🔹 HEADER --}}
    {{-- ============================= --}}
    <header class="relative p-5 pt-6 pb-4 text-white shadow-lg fade-in"
        style="background: linear-gradient(135deg, var(--warna-tema) 100%, var(--warna-tema) 0%); border-bottom-left-radius: 2rem; border-bottom-right-radius: 2rem;">

        {{-- Foto & Nama --}}
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-3">
                @php
                $siswa = Auth::guard('siswa')->user();
                $foto = $siswa?->foto && file_exists(public_path('storage/' . $siswa->foto))
                ? asset('storage/' . $siswa->foto)
                : asset('images/user.png');
                @endphp

                <div class="w-10 h-10 rounded-full overflow-hidden">
                    <img src="{{ $foto }}" class="w-full h-full object-cover">
                </div>


                <div>
                    <h1 class="font-bold text-base leading-tight">
                        Halo, {{ Auth::guard('siswa')->user()->nama ?? 'Siswa' }}
                    </h1>
                    <p class="text-xs opacity-90">NISN : {{ Auth::guard('siswa')->user()->nisn ?? 'Siswa' }}</p>
                </div>
            </div>

            {{-- Tombol Logout --}}
            <form method="POST" action="{{ route('siswa.logout') }}"
                onsubmit="return confirm('Yakin ingin keluar?')">
                @csrf
                <button type="submit" title="Keluar"
                    class="p-1">
                    <ion-icon name="log-out-outline" class="text-4xl"></ion-icon>
                </button>
            </form>
        </div>

        {{-- Info saldo --}}
        @php
        $totalTagihan = \App\Models\Tagihan::where('siswa_id', Auth::guard('siswa')->id())->sum('jumlah');
        $totalDibayar = \App\Models\Tagihan::where('siswa_id', Auth::guard('siswa')->id())->sum('dibayar');
        $sisaTagihan = $totalTagihan - $totalDibayar;
        @endphp

        <div class="mt-4 glass rounded-2xl px-4 py-3 text-center shadow-md">
            <p class="text-xs text-gray-100 opacity-90">Total Tagihan Anda</p>
            <h2 class="text-2xl font-extrabold tracking-wide text-white">
                Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
            </h2>
            <p class="text-[11px] text-gray-200 opacity-80 mt-1">
                Dari total Rp {{ number_format($totalTagihan, 0, ',', '.') }}
            </p>
        </div>

        </div>

    </header>

    {{-- ============================= --}}
    {{-- 🧾 KONTEN HALAMAN --}}
    {{-- ============================= --}}
    <main class="flex-1 p-5 pb-28 fade-in">
        {{ $slot }}
    </main>

    {{-- ============================= --}}
    {{-- 🌈 NAVBAR BAWAH MODERN --}}
    {{-- ============================= --}}
    <nav class="fixed bottom-0 left-0 w-full bg-white/90 backdrop-blur-lg border-t border-gray-200 
                shadow-2xl rounded-t-3xl px-6 py-2 flex justify-between items-center z-50 fade-in">

        {{-- Dashboard --}}
        <a href="{{ route('siswa.dashboard') }}"
            class="flex flex-col items-center text-[11px] font-medium transition-all
           {{ request()->routeIs('siswa.dashboard') ? 'text-[var(--warna-tema)] scale-110' : 'text-gray-500 hover:text-[var(--warna-tema)]' }}">
            <ion-icon name="home-outline" class="text-2xl mb-0.5"></ion-icon>
            <span>Home</span>
        </a>

        {{-- Tagihan --}}
        <a href="{{ route('siswa.tagihan') }}"
            class="flex flex-col items-center text-[11px] font-medium transition-all
           {{ request()->routeIs('siswa.tagihan') ? 'text-[var(--warna-tema)] scale-110' : 'text-gray-500 hover:text-[var(--warna-tema)]' }}">
            <ion-icon name="document-text-outline" class="text-2xl mb-0.5"></ion-icon>
            <span>Tagihan</span>
        </a>

        {{-- Tombol Tengah Glow --}}
        <div class="relative -mt-10">
            @php
            $tagihanAktif = \App\Models\Tagihan::where('siswa_id', Auth::guard('siswa')->id())
            ->where('status', '!=', 'Lunas')
            ->orderBy('tanggal_tagih', 'asc')
            ->first();
            @endphp

            <a href="{{ $tagihanAktif ? route('siswa.pembayaran.show', $tagihanAktif->id) : route('siswa.tagihan') }}"
                class="w-16 h-16 flex items-center justify-center rounded-full shadow-lg
                      hover:scale-105 transition-all text-white relative"
                style="background: var(--warna-tema); box-shadow: 0 0 5px var(--warna-tema);">
                <ion-icon name="cash-outline" class="text-3xl"></ion-icon>
            </a>
        </div>

        {{-- History --}}
        <a href="{{ route('siswa.transaksi') }}"
            class="flex flex-col items-center text-[11px] font-medium transition-all
           {{ request()->routeIs('siswa.transaksi') ? 'text-[var(--warna-tema)] scale-110' : 'text-gray-500 hover:text-[var(--warna-tema)]' }}">
            <ion-icon name="time-outline" class="text-2xl mb-0.5"></ion-icon>
            <span>Riwayat</span>
        </a>

        {{-- Profil --}}
        <a href="{{ route('siswa.profil') }}"
            class="flex flex-col items-center text-[11px] font-medium transition-all
           {{ request()->routeIs('siswa.profil') ? 'text-[var(--warna-tema)] scale-110' : 'text-gray-500 hover:text-[var(--warna-tema)]' }}">
            <ion-icon name="person-outline" class="text-2xl mb-0.5"></ion-icon>
            <span>Profil</span>
        </a>
    </nav>
</body>

</html>