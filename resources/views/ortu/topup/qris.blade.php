@extends('ortu.layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
<div class="p-6 text-center space-y-6">

    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Menyiapkan Pembayaran...
    </h2>

    <p class="text-gray-600 dark:text-gray-300 text-sm">
        Nominal Pembayaran:
        <span class="font-semibold">Rp {{ number_format($deposit->amount,0,',','.') }}</span>
    </p>

    <!-- Loading Indicator -->
    <div class="flex justify-center mt-6">
        <svg class="animate-spin h-10 w-10 text-orange-500" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
    </div>

    <p class="text-gray-500 dark:text-gray-400 text-sm">
        Anda akan dialihkan ke halaman pembayaran QRIS DUITKU...
        <br>
        Jika tidak dialihkan, klik tombol di bawah ini:
    </p>

    <a href="{{ $paymentUrl }}"
       class="inline-block mt-4 px-5 py-3 bg-gradient-to-r from-orange-500 via-amber-500 to-pink-500 
       text-white rounded-lg font-semibold shadow hover:scale-105 transition">
       Buka Halaman Pembayaran
    </a>

    <a href="{{ route('ortu.topup.history') }}" 
       class="block mt-4 text-orange-600 dark:text-orange-300 text-sm hover:underline">
       Kembali ke Riwayat Top Up
    </a>

</div>

<!-- Auto Redirect -->
<script>
    setTimeout(function() {
        window.location.href = "{{ $paymentUrl }}";
    }, 1500);
</script>

@endsection
