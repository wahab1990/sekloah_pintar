@extends('member.layouts.app')

@section('content')
@php
$name = $pelanggan->nama ?? 'Member';
@endphp

<div class="max-w-6xl mx-auto space-y-8">

  {{-- ================= WELCOME CARD ================= --}}
  <div
    class="relative overflow-hidden
         rounded-3xl border
         border-slate-200 dark:border-white/10
         bg-gradient-to-br
         from-indigo-50 to-white
         dark:from-indigo-500/10 dark:to-white/5
         p-6">

    <div class="flex items-start justify-between gap-4">
      <div>
        <div class="text-sm text-slate-500 dark:text-slate-300">
          Selamat datang 👋
        </div>
        <div class="text-2xl md:text-3xl font-semibold">
          {{ $name }}
        </div>
        <div class="text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-md">
          Kelola pesanan, invoice, dan status aplikasi Anda secara real-time.
        </div>
      </div>

      <a href="{{ route('member.profile') }}"
        class="hidden sm:inline-flex items-center gap-2
              px-4 py-2 rounded-2xl text-sm font-medium
              border border-slate-300 dark:border-white/10
              bg-white dark:bg-white/5
              hover:bg-slate-100 dark:hover:bg-white/10
              transition">
        <ion-icon name="person-outline"></ion-icon>
        Profil
      </a>
    </div>

    {{-- ================= STATS ================= --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">

      {{-- TOTAL PESANAN --}}
      <div class="rounded-3xl p-4
                border border-slate-200 dark:border-white/10
                bg-white dark:bg-slate-950/40">
        <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <ion-icon name="receipt-outline"></ion-icon>
          Total Pesanan
        </div>
        <div class="text-2xl font-semibold mt-1">
          {{ $totalOrders }}
        </div>
      </div>

      {{-- TOTAL INVOICE --}}
      <div class="rounded-3xl p-4
                border border-slate-200 dark:border-white/10
                bg-white dark:bg-slate-950/40">
        <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <ion-icon name="document-text-outline"></ion-icon>
          Total Invoice
        </div>
        <div class="text-2xl font-semibold mt-1">
          {{ $totalInvoices }}
        </div>
      </div>

      {{-- STATUS --}}
      <div class="rounded-3xl p-4 col-span-2
                border border-slate-200 dark:border-white/10
                bg-white dark:bg-slate-950/40">
        <div class="text-xs text-slate-500 dark:text-slate-400 mb-2">
          Status Akun
        </div>

        <div class="flex flex-wrap gap-2 mt-3">
          <span class="px-3 py-1 text-xs rounded-full bg-emerald-500/10 text-emerald-400">
            ✔ Member Aktif
          </span>

          <span class="px-3 py-1 text-xs rounded-full bg-sky-500/10 text-sky-400">
            📄 Tracking Invoice
          </span>

          <a href="{{ route('member.support.index') }}"
            class="px-3 py-1 text-xs rounded-full bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20">
            🎧 Support Ticket
          </a>
        </div>

      </div>

    </div>
  </div>

  {{-- ================= RECENT INVOICE ================= --}}
  <div>

    <div class="flex items-center justify-between mb-3">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        <ion-icon name="document-outline"></ion-icon>
        Invoice Terbaru
      </h2>

      <a href="{{ route('member.invoices') }}"
        class="text-sm text-indigo-600 dark:text-indigo-300 hover:underline">
        Lihat Semua
      </a>
    </div>

    <div class="grid gap-3">

      @forelse($recentInvoices as $inv)

      @php
      $statusColor = match($inv->status) {
      'menunggu' => 'bg-yellow-500/10 text-yellow-600 border-yellow-500/20',
      'lunas' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20',
      'batal' => 'bg-red-500/10 text-red-600 border-red-500/20',
      default => 'bg-slate-500/10 text-slate-600 border-slate-500/20',
      };
      @endphp

      <a href="{{ route('member.invoices.show', $inv->id) }}"
        class="rounded-3xl p-4 transition
                border border-slate-200 dark:border-white/10
                bg-white dark:bg-white/5
                hover:bg-slate-100 dark:hover:bg-white/10">

        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="font-semibold">
              {{ $inv->nomor }}
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Total: Rp {{ number_format($inv->total_bayar) }}
            </div>
          </div>

          <span class="px-3 py-1 rounded-2xl text-xs font-semibold border {{ $statusColor }}">
            {{ strtoupper($inv->status) }}
          </span>
        </div>
      </a>

      @empty
      <div class="rounded-3xl p-4 text-sm
                  border border-slate-200 dark:border-white/10
                  bg-white dark:bg-white/5
                  text-slate-500 dark:text-slate-400">
        Belum ada invoice.
      </div>
      @endforelse

    </div>
  </div>

</div>
@endsection