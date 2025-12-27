@extends('member.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 space-y-6">

  {{-- HEADER --}}
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold
               text-slate-900 dark:text-white
               flex items-center gap-2">
      <ion-icon name="document-text-outline"
                class="text-indigo-500"></ion-icon>
      Invoice
    </h1>
  </div>

  {{-- LIST --}}
  <div class="grid gap-4">

    @forelse($invoices as $inv)

      @php
        $statusColor = match($inv->status) {
          'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400',
          'paid'      => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
          'failed'    => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
          'expired'   => 'bg-slate-200 text-slate-700 dark:bg-slate-500/10 dark:text-slate-300',
          default     => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400',
        };
      @endphp

      <a href="{{ route('member.invoices.show', $inv->id) }}"
         class="group block rounded-3xl p-5 transition
                bg-white dark:bg-slate-900
                border border-slate-200 dark:border-white/10
                hover:border-indigo-500/60">

        <div class="flex items-center justify-between gap-4">

          {{-- INFO --}}
          <div>
            <div class="font-semibold
                        text-slate-900 dark:text-white
                        flex items-center gap-1">
              <ion-icon name="receipt-outline"
                        class="text-indigo-500"></ion-icon>
              {{ $inv->nomor }}
            </div>

            <div class="text-xs mt-1
                        text-slate-500 dark:text-slate-400
                        flex items-center gap-1">
              <ion-icon name="cash-outline"></ion-icon>
              Total: Rp {{ number_format($inv->total_bayar) }}
            </div>

            @if($inv->payment_url)
              <div class="text-[11px] mt-1
                          text-indigo-600 dark:text-indigo-400
                          flex items-center gap-1">
                <ion-icon name="link-outline"></ion-icon>
                Link bayar tersedia
              </div>
            @endif
          </div>

          {{-- STATUS --}}
          <span class="inline-flex items-center gap-1
                       px-3 py-1 rounded-2xl text-xs font-semibold
                       {{ $statusColor }}">
            <ion-icon name="pulse-outline"></ion-icon>
            {{ strtoupper($inv->status) }}
          </span>

        </div>
      </a>

    @empty
      {{-- EMPTY --}}
      <div class="rounded-3xl p-6 text-center
                  bg-white dark:bg-slate-900
                  border border-slate-200 dark:border-white/10">

        <ion-icon name="file-tray-outline"
                  class="text-5xl text-slate-400 mb-3"></ion-icon>

        <div class="text-slate-500 dark:text-slate-400 text-sm">
          Belum ada invoice.
        </div>
      </div>
    @endforelse

  </div>

  {{-- PAGINATION --}}
  <div class="pt-4">
    {{ $invoices->links() }}
  </div>

</div>
@endsection
