@extends('member.layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-8 space-y-6 text-center">

    {{-- HEADER --}}
    <div class="space-y-1">
        <h1 class="text-2xl font-bold
                   text-slate-900 dark:text-white
                   flex items-center justify-center gap-2">
            <ion-icon name="card-outline"
                      class="text-indigo-500"></ion-icon>
            Pembayaran
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Selesaikan pembayaran untuk melanjutkan
        </p>
    </div>

    {{-- TOTAL --}}
    <div class="rounded-3xl p-6
                bg-white dark:bg-slate-900
                border border-slate-200 dark:border-white/10">

        <div class="text-sm text-slate-500 dark:text-slate-400">
            Total Bayar
        </div>

        <div class="text-3xl font-extrabold
                    bg-gradient-to-r from-indigo-600 to-purple-600
                    bg-clip-text text-transparent">
            Rp {{ number_format($invoice->total_bayar) }}
        </div>

        <div class="mt-2 text-xs text-slate-400">
            Invoice: {{ $invoice->nomor }}
        </div>
    </div>

    {{-- INFO --}}
    <div class="text-xs text-slate-500 dark:text-slate-400">
        Pembayaran diproses secara aman melalui Midtrans.
    </div>

    {{-- ACTION --}}
    <button id="pay-button"
            class="w-full flex items-center justify-center gap-2
                   px-6 py-3 rounded-2xl
                   bg-gradient-to-r from-indigo-600 to-purple-600
                   text-white font-semibold
                   hover:opacity-90 transition">
        <ion-icon name="wallet-outline"></ion-icon>
        Bayar Sekarang
    </button>

    {{-- BACK --}}
    <a href="{{ route('member.orders') }}"
       class="block text-sm text-slate-500 dark:text-slate-400 hover:underline">
        Kembali ke Pesanan
    </a>

</div>

{{-- MIDTRANS SNAP --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {
    snap.pay('{{ $snapToken }}', {

        onSuccess: function (result) {
            // pembayaran berhasil
            window.location.href = "{{ route('member.orders') }}";
        },

        onPending: function (result) {
            // pembayaran pending
            window.location.href = "{{ route('member.orders') }}";
        },

        onError: function (result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
        },

        onClose: function () {
            alert('Kamu menutup popup pembayaran sebelum selesai.');
        }

    });
});
</script>
@endsection
