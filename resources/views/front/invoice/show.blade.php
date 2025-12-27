@extends('layouts.front')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-20">

    <h1 class="text-2xl font-bold mb-6">
        Invoice {{ $invoice->nomor }}
    </h1>

    <div class="rounded-xl border p-6 bg-white space-y-4">
        <div class="flex justify-between">
            <span>Status</span>
            <span class="font-semibold">{{ strtoupper($invoice->status) }}</span>
        </div>

        <div class="flex justify-between">
            <span>Total</span>
            <span class="font-bold">
                Rp {{ number_format($invoice->total_bayar,0,',','.') }}
            </span>
        </div>
    </div>

</section>
@endsection