@extends('ortu.layouts.app')

@section('title', 'Status Pembayaran')

@section('content')
<div class="p-6 text-center">

    <ion-icon name="hourglass-outline" class="text-6xl text-indigo-500 mx-auto mb-4"></ion-icon>

    <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200">
        Pembayaran Sedang Diproses
    </h2>

    <p class="text-gray-500 dark:text-gray-300 mt-2">
        Kami sedang menunggu konfirmasi dari sistem pembayaran Tripay.
        Status akhir akan diperbarui otomatis.
    </p>

    <a href="{{ route('ortu.tagihan.index') }}"
        class="block mt-6 bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-3 rounded-xl font-semibold shadow hover:opacity-90">
        Kembali ke Daftar Tagihan
    </a>
</div>
@endsection
