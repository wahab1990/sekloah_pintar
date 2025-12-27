@extends('member.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 space-y-8">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold
                   text-slate-900 dark:text-white
                   flex items-center gap-2">
            <ion-icon name="document-text-outline"
                      class="text-indigo-500"></ion-icon>
            Detail Invoice
        </h1>
    </div>

    {{-- INFO INVOICE --}}
    <div class="rounded-3xl p-6
                bg-white dark:bg-slate-900
                border border-slate-200 dark:border-white/10
                space-y-4">

        <div class="flex justify-between text-sm">
            <div class="text-slate-500 dark:text-slate-400">
                No Invoice
            </div>
            <div class="font-semibold
                        text-slate-900 dark:text-white">
                {{ $invoice->nomor }}
            </div>
        </div>

        @php
            $statusColor = match($invoice->status) {
                'menunggu' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400',
                'paid'     => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
                'failed'   => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
                'expired'  => 'bg-slate-200 text-slate-700 dark:bg-slate-500/10 dark:text-slate-300',
                default    => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400',
            };
        @endphp

        <div class="flex justify-between items-center text-sm">
            <div class="text-slate-500 dark:text-slate-400">
                Status
            </div>
            <span class="inline-flex items-center gap-1
                         px-3 py-1 rounded-2xl text-xs font-semibold
                         {{ $statusColor }}">
                <ion-icon name="pulse-outline"></ion-icon>
                {{ strtoupper($invoice->status) }}
            </span>
        </div>

        <div class="flex justify-between text-sm">
            <div class="text-slate-500 dark:text-slate-400">
                Jatuh Tempo
            </div>
            <div class="text-slate-900 dark:text-white">
                {{ optional($invoice->jatuh_tempo)->format('d M Y H:i') ?? '-' }}
            </div>
        </div>

    </div>

    {{-- ITEM --}}
    <div class="rounded-3xl p-6
                bg-white dark:bg-slate-900
                border border-slate-200 dark:border-white/10
                space-y-4">

        <h2 class="text-sm font-semibold
                   text-slate-700 dark:text-slate-300
                   flex items-center gap-1">
            <ion-icon name="layers-outline"></ion-icon>
            Rincian Item
        </h2>

        @foreach($invoice->pesanan->items as $item)
            <div class="flex justify-between items-start text-sm">
                <div>
                    <div class="font-semibold
                                text-slate-900 dark:text-white">
                        {{ $item->paket->produk->nama }}
                    </div>
                    <div class="text-xs
                                text-slate-500 dark:text-slate-400">
                        {{ $item->paket->nama }}
                    </div>
                </div>
                <div class="font-medium
                            text-slate-900 dark:text-white">
                    Rp {{ number_format($item->subtotal) }}
                </div>
            </div>
        @endforeach

    </div>

    {{-- TOTAL --}}
    <div class="rounded-3xl p-6
                bg-gradient-to-r from-indigo-600 to-purple-600
                text-white
                flex justify-between items-center text-lg font-bold">
        <div class="flex items-center gap-2">
            <ion-icon name="cash-outline"></ion-icon>
            Total Bayar
        </div>
        <div>
            Rp {{ number_format($invoice->total_bayar) }}
        </div>
    </div>

    {{-- ACTION --}}
    <div class="flex justify-end flex-wrap gap-3">

        {{-- KEMBALI --}}
        <a href="{{ route('member.invoices') }}"
           class="px-6 py-2 rounded-2xl
                  border border-slate-300 dark:border-white/10
                  text-slate-600 dark:text-slate-300
                  hover:bg-slate-100 dark:hover:bg-white/5 transition">
            Kembali
        </a>

        {{-- BAYAR --}}
        @if($invoice->status === 'menunggu')
            <a href="{{ route('member.invoice.pay', $invoice->id) }}"
               class="flex items-center gap-2
                      px-6 py-2 rounded-2xl
                      bg-gradient-to-r from-indigo-600 to-purple-600
                      text-white font-semibold
                      hover:opacity-90 transition">
                <ion-icon name="card-outline"></ion-icon>
                Bayar Sekarang
            </a>
        @endif

    </div>

</div>
@endsection
