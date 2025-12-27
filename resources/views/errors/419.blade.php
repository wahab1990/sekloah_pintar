<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sesi Berakhir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-950 text-gray-100 p-6">
    <div class="bg-gray-900 rounded-2xl p-6 max-w-sm text-center">
        <div class="text-2xl mb-3">⏳</div>
        <div class="font-bold text-lg">Sesi Berakhir</div>
        <p class="text-sm text-gray-400 mt-2">
            Silakan login ulang untuk melanjutkan.
        </p>
        <a href="{{ route('nasabah.login') }}"
           class="mt-5 inline-block w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 transition font-semibold">
            Login Ulang
        </a>
    </div>
</body>
</html>
