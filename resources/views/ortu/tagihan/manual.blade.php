@extends('ortu.layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<div class="p-5 space-y-6">

    <h1 class="text-lg font-bold text-gray-800 dark:text-gray-200 flex items-center gap-2">
        <ion-icon name="cash-outline" class="text-red-500 text-2xl"></ion-icon>
        Transfer Manual
    </h1>

    <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-200 dark:border-gray-700">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jumlah Yang Harus Dibayar</p>
        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($amount, 0, ',', '.') }}</p>
    </div>

    {{-- Form Upload --}}
    <form action="{{ route('ortu.tagihan.manual.store', $tagihan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input type="hidden" name="amount" value="{{ $amount }}">

        <div>
            <label class="text-sm font-medium">Upload Bukti Transfer</label>
            <input type="file" name="bukti" accept="image/*" required
                class="w-full mt-1 px-4 py-2 rounded-lg border dark:bg-gray-800 dark:border-gray-700 text-sm">
        </div>

        <button type="submit"
            class="w-full py-3 rounded-xl bg-gradient-to-r from-red-500 to-pink-500 text-white font-semibold shadow-lg hover:scale-[1.02] transition">
            Konfirmasi Pembayaran
        </button>
    </form>

</div>
@endsection
