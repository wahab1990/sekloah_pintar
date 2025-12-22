<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --theme: {
                    {
                    $setting->warna_tema ?? '#22c55e'
                }
            }
        }

        ;
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 p-6">

    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-xl text-center">
        <h1 class="text-2xl font-bold mb-6" style="color:var(--theme)">Cek Status Pendaftaran</h1>

        <form action="{{ route('ppdb.status.check') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="kode" placeholder="Masukkan Nomor Pendaftaran"
                class="w-full p-3 rounded-xl border focus:ring-2 focus:ring-[var(--theme)] dark:bg-gray-700 dark:text-white" required>
            <button class="w-full py-3 rounded-xl text-white font-semibold shadow-lg"
                style="background:var(--theme)">CEK STATUS</button>
        </form>

        <a href="/" class="block mt-4 text-sm opacity-75 hover:opacity-100">← Kembali ke Beranda</a>
    </div>

</body>

</html>