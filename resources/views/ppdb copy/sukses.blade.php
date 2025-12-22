@php
use App\Models\Setting;
$setting = Setting::first();
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pendaftaran Berhasil - {{ $setting->nama ?? 'PPDB' }}</title>

    <!-- ✅ Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('storage/' . ($setting->logo ?? 'favicon.png')) }}">

    <!-- ✅ Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ✅ Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        :root {
            --theme: {{$setting->warna_tema ?? '#22c55e'}}
        }

        .fade-in {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeIn .7s ease-out forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glow-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(18px);
            border-radius: 22px;
            border: 1px solid rgba(230, 230, 230, 0.7);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .btn-main {
            background: var(--theme);
            transition: .25s;
        }

        .btn-main:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }
    </style>

</head>

<body class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-gray-100 to-gray-200 text-gray-800">

    <div class="fade-in max-w-lg w-full p-8 text-center glow-card">

        <!-- 🎉 Icon Celebrasi -->
        <div class="text-6xl mb-5 animate-bounce">
            <ion-icon name="sparkles-outline" style="color: var(--theme)"></ion-icon>
        </div>

        <!-- Judul -->
        <h1 class="text-3xl font-extrabold mb-1" style="color: var(--theme)">
            Pendaftaran Berhasil!
        </h1>
        <p class="text-gray-600 mb-6">Terima kasih, data pendaftaran Anda telah kami terima.</p>

        <!-- Info -->
        <div class="bg-white/90 border border-gray-200 p-6 rounded-3xl shadow-md mb-6 text-center">

            <div class="space-y-6">

                <!-- Nama -->
                <div class="flex flex-col items-center gap-2">
                    <div class="h-12 w-12 flex items-center justify-center rounded-2xl bg-[var(--theme)]/10 text-[var(--theme)] shadow-sm">
                        <ion-icon name="person-outline" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Nama Lengkap</p>
                        <p class="font-semibold text-lg text-gray-800">{{ $pendaftar->nama_lengkap }}</p>
                    </div>
                </div>

                <!-- Lembaga -->
                <div class="flex flex-col items-center gap-1">
                    <div class="h-12 w-12 flex items-center justify-center rounded-2xl bg-[var(--theme)]/10 text-[var(--theme)] shadow-sm">
                        <ion-icon name="school-outline" class="text-2xl"></ionicon>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Lembaga Tujuan</p>
                        <p class="font-semibold text-lg text-gray-800">{{ $pendaftar->lembaga->nama ?? '-' }}</p>
                    </div>
                </div>

                <!-- Nomor Pendaftaran -->
                <div class="flex flex-col items-center gap-1 pt-2">
                    <div class="h-12 w-12 flex items-center justify-center rounded-2xl bg-[var(--theme)]/10 text-[var(--theme)] shadow-sm">
                        <ion-icon name="id-card-outline" class="text-2xl"></ion-icon>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Nomor Pendaftaran</p>
                        <p class="text-3xl font-black tracking-tight" style="color: var(--theme)">
                            {{ $pendaftar->kode_pendaftaran }}
                        </p>
                    </div>
                </div>
                @if($pendaftar->qr_code)
                <div class="pt-4 flex flex-col items-center gap-2">
                    <img src="{{ asset('storage/'.$pendaftar->qr_code) }}" class="w-36 h-36 shadow-lg border border-gray-200">
                    <p class="text-xs text-gray-500">Scan untuk cek status pendaftaran</p>
                </div>
                @endif

            </div>

        </div>

        <!-- Tombol Cetak -->
        <a href="{{ route('ppdb.cetak', ['nomor' => $pendaftar->kode_pendaftaran]) }}"
            class="btn-main flex items-center justify-center gap-2 w-full py-3 rounded-xl text-white font-semibold shadow-lg">
            <ion-icon name="print-outline"></ion-icon> CETAK / DOWNLOAD BUKTI
        </a>

        <!-- Kembali -->
        <a href="/" class="mt-5 inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 transition">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Beranda
        </a>

    </div>

</body>

</html>