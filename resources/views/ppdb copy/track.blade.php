<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root{
            --theme: {{ $setting->warna_tema ?? '#22c55e' }};
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-950 px-4">

    <div class="max-w-md w-full bg-white/80 dark:bg-gray-800/70 backdrop-blur-xl border border-white/30 dark:border-gray-700 rounded-3xl shadow-2xl p-8 text-center animate-fade-in">

        <!-- Judul -->
        <h1 class="text-3xl font-extrabold mb-2" style="color:var(--theme)">
            Status Pendaftaran
        </h1>
        <p class="text-gray-600 dark:text-gray-300 mb-6 text-sm">
            Nomor: <strong>{{ $pendaftar->kode_pendaftaran }}</strong>
        </p>

        <!-- Nama Pendaftar -->
        <p class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
            {{ $pendaftar->nama_lengkap }}
        </p>

        <!-- Status Box -->
        <div class="rounded-2xl p-5 font-semibold text-sm flex flex-col items-center gap-2
            @if($pendaftar->status=='pending') bg-yellow-50 text-yellow-700 border border-yellow-300
            @elseif($pendaftar->status=='diterima') bg-green-50 text-green-700 border border-green-300
            @elseif($pendaftar->status=='cadangan') bg-blue-50 text-blue-700 border border-blue-300
            @else bg-red-50 text-red-700 border border-red-300 @endif">

            @if($pendaftar->status=='pending')
                <ion-icon name="time-outline" class="text-3xl"></ion-icon>
                Sedang dalam proses verifikasi
            @elseif($pendaftar->status=='diterima')
                <ion-icon name="checkmark-circle-outline" class="text-3xl"></ion-icon>
                <span class="text-green-700 font-bold text-lg">DITERIMA ✅</span>
            @elseif($pendaftar->status=='cadangan')
                <ion-icon name="alert-circle-outline" class="text-3xl"></ion-icon>
                <span class="font-bold">Menunggu Kuota</span>
            @else
                <ion-icon name="close-circle-outline" class="text-3xl"></ion-icon>
                <span class="text-red-700 font-bold text-lg">TIDAK DITERIMA ❌</span>
            @endif
        </div>

        <!-- Catatan Seleksi -->
        @if($pendaftar->catatan_seleksi)
            <div class="mt-6 text-left bg-gray-50 dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                <p class="text-xs uppercase tracking-wide font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Catatan Seleksi
                </p>
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-sm">
                    {{ $pendaftar->catatan_seleksi }}
                </p>
            </div>
        @endif

        <!-- Tombol -->
        <div class="mt-8">
            <a href="/" class="inline-block px-5 py-2 rounded-lg text-sm font-medium bg-gray-800 text-white hover:bg-gray-900 dark:bg-gray-700 dark:hover:bg-gray-600 transition">
                ← Kembali
            </a>
        </div>
    </div>

    <!-- Icon Library -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons.js"></script>

</body>
</html>
