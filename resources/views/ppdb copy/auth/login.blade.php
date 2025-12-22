<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login PPDB - Wali</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-sky-100 to-indigo-100">

    <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-6">
        <h1 class="text-xl font-bold text-center mb-1">PPDB Yayasan</h1>
        <p class="text-center text-sm text-gray-600 mb-4">
            Login dengan nomor WhatsApp untuk melanjutkan pendaftaran.
        </p>

        @if (session('status'))
            <div class="mb-3 text-xs text-green-700 bg-green-100 border border-green-300 rounded p-2">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-3 text-xs text-red-700 bg-red-100 border border-red-300 rounded p-2">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Request OTP --}}
        <form action="{{ route('ppdb.request-otp') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nomor WhatsApp
                </label>
                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp') }}"
                       placeholder="Contoh: 08xxxxxxxxxx"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <p class="text-[11px] text-gray-500 mt-1">
                    Gunakan nomor aktif, kode OTP akan dikirim via WhatsApp.
                </p>
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                Kirim Kode OTP
            </button>
        </form>

        <hr class="my-4">

        {{-- Form Verifikasi OTP --}}
        <form action="{{ route('ppdb.verify-otp') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="no_hp" value="{{ old('no_hp') }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kode OTP
                </label>
                <input type="text"
                       name="otp"
                       placeholder="Masukkan 6 digit kode OTP"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                Verifikasi & Masuk
            </button>
        </form>

        <p class="text-[11px] text-center text-gray-400 mt-4">
            Jika tidak menerima OTP, tunggu 1–2 menit lalu kirim ulang.
        </p>
    </div>

</body>
</html>
