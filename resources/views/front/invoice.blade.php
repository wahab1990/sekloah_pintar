@extends('layouts.front')

@section('content')

<div class="max-w-xl mx-auto px-6 py-20">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-xl font-bold mb-4">
            Invoice {{ $invoice->nomor }}
        </h1>

        <div class="text-sm text-gray-600">
            <p>Pelanggan: <strong>{{ $invoice->pesanan->pelanggan->nama }}</strong></p>
            <p>Total Bayar:</p>
        </div>

        <div class="text-3xl font-bold text-brand my-4">
            Rp {{ number_format($invoice->total_bayar,0,',','.') }}
        </div>

        @if($invoice->payment_url)
            <a href="{{ $invoice->payment_url }}"
               class="block text-center bg-brand text-white py-3 rounded-lg font-semibold">
                Bayar Sekarang
            </a>
        @else
            <p class="text-red-600 text-sm">Link pembayaran belum tersedia.</p>
        @endif
    </div>
</div>

@endsection
