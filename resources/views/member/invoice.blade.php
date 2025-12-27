@extends('layouts.front')

@section('content')
<div class="max-w-xl mx-auto px-6 py-20">
    <div class="bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold">Invoice {{ $invoice->nomor }}</h1>

        <div class="text-3xl font-bold text-brand my-4">
            Rp {{ number_format($invoice->total_bayar,0,',','.') }}
        </div>

        @if($invoice->payment_url)
            <a href="{{ $invoice->payment_url }}"
               class="block text-center bg-brand text-white py-3 rounded-lg font-semibold">
                Bayar Sekarang
            </a>
        @endif
    </div>
</div>
@endsection
