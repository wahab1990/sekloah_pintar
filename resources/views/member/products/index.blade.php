@extends('member.layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold
                       text-slate-800 dark:text-white
                       flex items-center gap-2">
                <ion-icon name="apps-outline"
                          class="text-indigo-500"></ion-icon>
                Belanja Aplikasi
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Pilih solusi digital sesuai kebutuhanmu 🚀
            </p>
        </div>

        <a href="{{ route('member.cart') }}"
           class="flex items-center gap-1 text-sm font-medium
                  text-indigo-600 dark:text-indigo-400
                  hover:underline">
            <ion-icon name="cart-outline"></ion-icon>
            Keranjang
        </a>
    </div>

    {{-- GRID --}}
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        @foreach($products as $p)

        @php
            $paketAktif = $p->paket->where('is_active', true);
            $hargaMulai = $paketAktif->min('harga');
            $jenisPaket = $paketAktif->pluck('jenis')->unique();
        @endphp

        <div class="group relative rounded-3xl p-[1px]
                    bg-gradient-to-br
                    from-indigo-500/40 to-purple-600/40
                    hover:from-indigo-500 hover:to-purple-600
                    transition">

            <div class="rounded-3xl h-full p-5 flex flex-col
                        bg-white dark:bg-slate-900
                        border border-slate-200 dark:border-white/10">

                {{-- TITLE --}}
                <div class="space-y-1">
                    <div class="font-semibold text-lg
                                text-slate-800 dark:text-white
                                flex items-center gap-2">
                        <ion-icon name="cube-outline"
                                  class="text-purple-500"></ion-icon>
                        {{ $p->nama }}
                    </div>

                    <div class="text-xs text-slate-500 dark:text-slate-400
                                flex items-center gap-1">
                        <ion-icon name="pricetag-outline"></ion-icon>
                        {{ $p->kategori }}
                        @if($p->stack)
                            • {{ $p->stack }}
                        @endif
                    </div>
                </div>

                {{-- DESC --}}
                <div class="mt-3 text-sm
                            text-slate-600 dark:text-slate-300
                            flex-1">
                    {{ $p->deskripsi_singkat }}
                </div>

                {{-- BADGE --}}
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($jenisPaket as $jenis)
                        <span class="inline-flex items-center gap-1
                                     px-3 py-1 rounded-full text-[11px]
                                     bg-indigo-100 text-indigo-700
                                     dark:bg-indigo-500/10
                                     dark:text-indigo-300">
                            <ion-icon name="layers-outline"></ion-icon>
                            {{ strtoupper($jenis) }}
                        </span>
                    @endforeach
                </div>

                {{-- PRICE --}}
                <div class="mt-4">
                    <div class="text-xs text-slate-500 dark:text-slate-400
                                flex items-center gap-1">
                        <ion-icon name="cash-outline"></ion-icon>
                        Mulai dari
                    </div>

                    <div class="text-xl font-bold
                                text-slate-900 dark:text-white">
                        @if($hargaMulai)
                            Rp {{ number_format($hargaMulai) }}
                        @else
                            Konsultasi
                        @endif
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="mt-5 space-y-3">
                    <a href="{{ route('member.products.show', $p->id) }}"
                       class="flex items-center justify-center gap-2
                              w-full px-4 py-2.5 rounded-2xl
                              bg-gradient-to-r from-indigo-600 to-purple-600
                              text-white text-sm font-semibold
                              hover:opacity-90 transition">
                        <ion-icon name="eye-outline"></ion-icon>
                        Lihat Paket
                    </a>

                    @if($p->link_demo)
                        <a href="{{ $p->link_demo }}"
                           target="_blank"
                           class="flex items-center justify-center gap-1
                                  text-xs text-purple-600
                                  dark:text-purple-400
                                  hover:underline">
                            <ion-icon name="play-circle-outline"></ion-icon>
                            Live Demo
                        </a>
                    @endif
                </div>

            </div>
        </div>

        @endforeach
    </div>
</div>
@endsection
