@extends('member.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 space-y-8">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold
                   text-slate-900 dark:text-white
                   flex items-center gap-2">
            <ion-icon name="cart-outline" class="text-indigo-500"></ion-icon>
            Keranjang
        </h1>

        <a href="{{ route('member.products') }}"
           class="flex items-center gap-1 text-sm
                  text-indigo-600 dark:text-indigo-400 hover:underline">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Belanja Aplikasi
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl px-4 py-3 text-sm
                    bg-green-100 text-green-700
                    dark:bg-green-500/10 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl px-4 py-3 text-sm
                    bg-red-100 text-red-700
                    dark:bg-red-500/10 dark:text-red-400">
            {{ session('error') }}
        </div>
    @endif

    {{-- KERANJANG --}}
    @if($order && $order->items->count())

        <div class="space-y-4">

            @foreach($order->items as $item)
                <div class="rounded-3xl p-5
                            bg-white dark:bg-slate-900
                            border border-slate-200 dark:border-white/10">

                    <div class="flex justify-between items-start gap-4">

                        {{-- INFO PRODUK --}}
                        <div>
                            <div class="font-semibold text-lg
                                        text-slate-900 dark:text-white">
                                {{ $item->paket->produk->nama }}
                            </div>

                            <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $item->paket->nama }}
                                • {{ strtoupper($item->paket->jenis) }}
                                @if($item->paket->periode)
                                    • {{ ucfirst($item->paket->periode) }}
                                @endif
                            </div>

                            @if($item->paket->biaya_setup > 0)
                                <div class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">
                                    <ion-icon name="alert-circle-outline"></ion-icon>
                                    Biaya setup: Rp {{ number_format($item->paket->biaya_setup) }}
                                </div>
                            @endif
                        </div>

                        {{-- HAPUS (LOCK SAAT MENUNGGU) --}}
                        @if(!$order->invoice || $order->invoice->status !== 'menunggu')
                            <form method="POST" action="{{ route('member.cart.remove', $item->id) }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-1 text-xs
                                               text-red-500 hover:underline">
                                    <ion-icon name="trash-outline"></ion-icon>
                                    Hapus
                                </button>
                            </form>
                        @endif

                    </div>

                    {{-- HARGA --}}
                    <div class="mt-4 flex justify-between items-center text-sm">
                        <div class="text-slate-500 dark:text-slate-400">
                            {{ $item->qty }} × Rp {{ number_format($item->harga) }}
                        </div>
                        <div class="font-semibold text-slate-900 dark:text-white">
                            Rp {{ number_format($item->subtotal) }}
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        {{-- TOTAL --}}
        <div class="rounded-3xl p-5
                    bg-gradient-to-r from-indigo-600 to-purple-600
                    text-white flex justify-between items-center">
            <div class="text-lg font-semibold flex items-center gap-2">
                <ion-icon name="calculator-outline"></ion-icon>
                Total
            </div>
            <div class="text-xl font-extrabold">
                Rp {{ number_format($order->total) }}
            </div>
        </div>

        {{-- ACTION --}}
        <div class="flex justify-end flex-wrap gap-3">

            {{-- TAMBAH PRODUK --}}
            <a href="{{ route('member.products') }}"
               class="px-6 py-2 rounded-2xl
                      border border-slate-300 dark:border-white/10
                      text-slate-600 dark:text-slate-300
                      hover:bg-slate-100 dark:hover:bg-white/5 transition">
                Tambah Produk
            </a>

            {{-- LOGIKA BAYAR --}}
            @if($order->invoice)

                {{-- STATUS MENUNGGU --}}
                @if($order->invoice->status === 'menunggu')
                    <a href="{{ route('member.invoices.show', $order->invoice->id) }}"
                       class="flex items-center gap-2
                              px-6 py-2 rounded-2xl
                              bg-gradient-to-r from-indigo-600 to-purple-600
                              text-white font-semibold">
                        <ion-icon name="wallet-outline"></ion-icon>
                        Lanjutkan Pembayaran
                    </a>

                {{-- STATUS LUNAS --}}
                @elseif($order->invoice->status === 'lunas')
                    <span class="px-6 py-2 rounded-2xl
                                 bg-green-100 text-green-700
                                 dark:bg-green-500/10 dark:text-green-400
                                 font-semibold flex items-center gap-2">
                        <ion-icon name="checkmark-circle-outline"></ion-icon>
                        Sudah Dibayar
                    </span>
                @endif

            {{-- BELUM ADA INVOICE --}}
            @else
                <form method="POST" action="{{ route('member.checkout') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-2
                                   px-6 py-2 rounded-2xl
                                   bg-gradient-to-r from-indigo-600 to-purple-600
                                   text-white font-semibold">
                        <ion-icon name="wallet-outline"></ion-icon>
                        Bayar Sekarang
                    </button>
                </form>
            @endif

        </div>

    @else
        {{-- EMPTY --}}
        <div class="rounded-3xl p-10 text-center
                    bg-white dark:bg-slate-900
                    border border-slate-200 dark:border-white/10">

            <ion-icon name="cart-outline" class="text-5xl text-slate-400 mb-4"></ion-icon>
            <div class="text-slate-500 dark:text-slate-400 mb-4">
                Keranjang kamu masih kosong.
            </div>

            <a href="{{ route('member.products') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl
                      bg-gradient-to-r from-indigo-600 to-purple-600
                      text-white font-semibold">
                <ion-icon name="apps-outline"></ion-icon>
                Belanja Aplikasi
            </a>
        </div>
    @endif

</div>
@endsection
