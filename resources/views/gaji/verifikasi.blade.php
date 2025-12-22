<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Slip Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

<div class="bg-white shadow-xl rounded-xl p-6 w-full max-w-lg">
    <h1 class="text-xl font-bold text-center mb-4 text-indigo-600">
        Verifikasi Slip Gaji
    </h1>

    <div class="space-y-2 text-sm">
        <p><b>Nama Pegawai:</b> {{ $guru->nama }}</p>
        <p><b>Jabatan:</b> {{ $guru->jabatan ?? '-' }}</p>
        <p><b>Periode:</b> {{ $gaji->periode }}</p>
        <p><b>Status Pembayaran:</b>
            <span class="px-2 py-1 bg-green-100 text-green-700 rounded">
                {{ strtoupper($gaji->status_pembayaran) }}
            </span>
        </p>
        <p><b>Total Gaji Bersih:</b> Rp {{ number_format($gaji->total_gaji_bersih,0,',','.') }}</p>
    </div>

    <div class="mt-4 text-center">
        <p class="text-xs text-gray-600">Slip ini asli dan diverifikasi melalui QR Code.</p>
    </div>
</div>

</body>
</html>
