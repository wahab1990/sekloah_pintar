<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP PPDB</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-md mx-auto mt-20 bg-white p-8 rounded-xl shadow-lg">

    <h2 class="text-xl font-bold text-center text-green-700">
        Verifikasi Kode OTP
    </h2>

    <p class="text-center text-sm mt-1 text-gray-600">
        Kode OTP telah dikirim ke WhatsApp Anda.
    </p>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-3 py-2 rounded text-sm mt-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('ppdb.verify-otp') }}" class="mt-6">
        @csrf
        <label class="text-sm font-medium text-gray-700">Kode OTP</label>
        <input type="text" name="otp" maxlength="6" required
            class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-green-500"
            placeholder="Masukkan 6 digit OTP">

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg mt-5 transition">
            Verifikasi OTP
        </button>

        <p class="text-center text-sm mt-4 text-gray-700">
            Tidak menerima kode? 
            <a href="{{ route('ppdb.login') }}" class="text-green-600 font-semibold">Kirim ulang</a>
        </p>
    </form>
</div>

</body>
</html>
