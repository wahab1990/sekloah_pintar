@extends('member.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 space-y-6">

  {{-- HEADER --}}
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold
               text-slate-900 dark:text-white
               flex items-center gap-2">
      <ion-icon name="receipt-outline"
                class="text-indigo-500"></ion-icon>
      Detail Pesanan
    </h1>

    <a href="{{ route('member.products') }}"
       class="flex items-center gap-1 text-sm
              text-indigo-600 dark:text-indigo-400
              hover:underline">
      <ion-icon name="arrow-back-outline"></ion-icon>
      Belanja Aplikasi
    </a>
  </div>

  {{-- CARD ORDER --}}
  <div class="rounded-3xl p-6
              bg-white dark:bg-slate-900
              border border-slate-200 dark:border-white/10">

    {{-- HEADER ORDER --}}
    <div class="flex items-center justify-between">
      <div>
        <div class="text-sm text-slate-500 dark:text-slate-400">
          Kode Pesanan
        </div>
        <div class="text-2xl font-semibold
                    text-slate-900 dark:text-white">
          {{ $order->kode }}
        </div>
      </div>

      {{-- STATUS --}}
      @php
        $statusColor = match($order->status) {
          'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400',
          'paid'      => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
          'failed'    => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
          'expired'   => 'bg-slate-200 text-slate-700 dark:bg-slate-500/10 dark:text-slate-300',
          default     => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400',
        };
      @endphp

      <span class="inline-flex items-center gap-1
                   px-3 py-1 rounded-2xl text-xs font-semibold
                   {{ $statusColor }}">
        <ion-icon name="pulse-outline"></ion-icon>
        {{ strtoupper($order->status) }}
      </span>
    </div>

    {{-- SUMMARY --}}
    <div class="grid sm:grid-cols-2 gap-4 mt-6">

      <!-- <div class="rounded-2xl p-4
                  bg-slate-50 dark:bg-slate-800/60
                  border border-slate-200 dark:border-white/10">
        <div class="text-xs text-slate-500 dark:text-slate-400
                    flex items-center gap-1">
          <ion-icon name="pricetag-outline"></ion-icon>
          Subtotal
        </div>
        <div class="text-lg font-semibold
                    text-slate-900 dark:text-white">
          Rp {{ number_format($order->subtotal) }}
        </div>
      </div> -->

      <div class="rounded-2xl p-4
                  bg-slate-50 dark:bg-slate-800/60
                  border border-slate-200 dark:border-white/10">
        <div class="text-xs text-slate-500 dark:text-slate-400
                    flex items-center gap-1">
          <ion-icon name="cash-outline"></ion-icon>
          Total
        </div>
        <div class="text-lg font-semibold
                    text-slate-900 dark:text-white">
          Rp {{ number_format($order->total) }}
        </div>
      </div>

    </div>

    {{-- INVOICE --}}
    @if($order->invoice)
      <div class="mt-6 rounded-2xl p-5
                  bg-gradient-to-r from-indigo-500/10 to-purple-500/10
                  border border-indigo-500/20">

        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="font-semibold
                        text-slate-900 dark:text-white
                        flex items-center gap-1">
              <ion-icon name="document-text-outline"
                        class="text-indigo-500"></ion-icon>
              Invoice {{ $order->invoice->nomor }}
            </div>

            <div class="text-xs mt-1
                        text-slate-600 dark:text-slate-400">
              Status:
              <span class="font-semibold">
                {{ strtoupper($order->invoice->status) }}
              </span>
            </div>
          </div>

          <a href="{{ route('member.invoices.show', $order->invoice->id) }}"
             class="flex items-center gap-2
                    px-4 py-2 rounded-2xl
                    bg-gradient-to-r from-indigo-600 to-purple-600
                    text-white text-sm font-semibold
                    hover:opacity-90 transition">
            <ion-icon name="eye-outline"></ion-icon>
            Lihat Invoice
          </a>
        </div>

      </div>
    @endif

  </div>

</div>
@endsection
