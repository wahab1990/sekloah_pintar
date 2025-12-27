@extends('member.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3
                sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold
                   text-slate-900 dark:text-white
                   flex items-center gap-2">
            <ion-icon name="receipt-outline"
                      class="text-indigo-500"></ion-icon>
            Pesanan
        </h1>
    </div>

    {{-- LIST PESANAN --}}
    <div class="grid gap-4">

        @forelse($orders as $o)

            @php
                $statusColor = match($o->status) {
                    'draft'    => 'bg-slate-200 text-slate-700 dark:bg-slate-500/10 dark:text-slate-300',
                    'menunggu' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400',
                    'lunas'    => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
                    'batal'    => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
                    default    => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400',
                };
            @endphp

            <div
                class="group rounded-3xl p-5 transition
                       bg-white dark:bg-slate-900
                       border border-slate-200 dark:border-white/10
                       hover:border-indigo-500/60">

                <div class="flex flex-col gap-4
                            sm:flex-row sm:items-center sm:justify-between">

                    {{-- INFO --}}
                    <a href="{{ route('member.orders.show', $o->id) }}"
                       class="flex-1 space-y-1">

                        <div class="font-semibold
                                    text-slate-900 dark:text-white
                                    flex items-center gap-1">
                            <ion-icon name="document-text-outline"
                                      class="text-indigo-500"></ion-icon>
                            {{ $o->kode }}
                        </div>

                        <div class="text-xs
                                    text-slate-500 dark:text-slate-400
                                    flex items-center gap-1">
                            <ion-icon name="cash-outline"></ion-icon>
                            Total: Rp {{ number_format($o->total) }}
                        </div>

                        @if($o->invoice)
                            <div class="text-[11px]
                                        text-indigo-600 dark:text-indigo-400
                                        flex items-center gap-1">
                                <ion-icon name="receipt-outline"></ion-icon>
                                Invoice: {{ $o->invoice->nomor }}
                            </div>
                        @endif
                    </a>

                    {{-- STATUS & AKSI --}}
                    <div class="flex flex-col gap-2
                                sm:items-end sm:text-right">

                        {{-- STATUS --}}
                        <span class="inline-flex items-center gap-1
                                     px-3 py-1 rounded-2xl
                                     text-xs font-semibold
                                     w-fit
                                     {{ $statusColor }}">
                            <ion-icon name="pulse-outline"></ion-icon>
                            {{ strtoupper($o->status) }}
                        </span>

                        @if($o->status === 'menunggu')
                            <span class="text-[11px] text-slate-400">
                                Pembayaran belum selesai
                            </span>
                        @endif

                        {{-- ACTIONS --}}
                        <div class="flex gap-4 text-xs">

                            @if(in_array($o->status, ['draft', 'batal']))
                                <form method="POST"
                                      action="{{ route('member.orders.destroy', $o->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="flex items-center gap-1
                                                   text-red-600 dark:text-red-400
                                                   hover:underline">
                                        <ion-icon name="trash-outline"></ion-icon>
                                        Hapus
                                    </button>
                                </form>
                            @endif

                            @if($o->status === 'menunggu')
                                <form method="POST"
                                      action="{{ route('member.orders.cancel', $o->id) }}"
                                      onsubmit="return confirm('Batalkan pesanan ini?')">
                                    @csrf

                                    <button type="submit"
                                            class="flex items-center gap-1
                                                   text-orange-600 dark:text-orange-400
                                                   hover:underline">
                                        <ion-icon name="close-circle-outline"></ion-icon>
                                        Batalkan
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

        @empty
            {{-- EMPTY STATE --}}
            <div class="rounded-3xl p-12 text-center
                        bg-white dark:bg-slate-900
                        border border-slate-200 dark:border-white/10">

                <ion-icon name="file-tray-outline"
                          class="text-6xl text-slate-400 mb-4"></ion-icon>

                <div class="text-slate-500 dark:text-slate-400 mb-6">
                    Kamu belum memiliki pesanan.
                </div>

                <a href="{{ route('member.products') }}"
                   class="inline-flex items-center gap-2
                          px-6 py-3 rounded-2xl
                          bg-gradient-to-r from-indigo-600 to-purple-600
                          text-white font-semibold
                          hover:opacity-90 transition">
                    <ion-icon name="apps-outline"></ion-icon>
                    Belanja Aplikasi
                </a>
            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="pt-4">
        {{ $orders->links() }}
    </div>

</div>
@endsection
