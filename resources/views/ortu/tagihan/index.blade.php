@extends('ortu.layouts.app')

@section('title', 'Daftar Tagihan')

@section('content')
<div class="p-4 space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-lg font-bold text-gray-800 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="document-text-outline" class="text-red-500 text-2xl"></ion-icon>
            Tagihan - {{ $siswa->nama ?? '-' }}
        </h1>
    </div>

    {{-- LIST TAGIHAN --}}
    @forelse($tagihans as $t)

    @php
    $total = (int) $t->jumlah;
    $bayar = (int) $t->dibayar;
    $sisa = max(0, $total - $bayar);
    $persen = $total > 0 ? round(($bayar / $total) * 100) : 0;
    @endphp

    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md border border-gray-100 dark:border-gray-700">

        <div class="flex justify-between items-start mb-3">
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">
                    {{ $t->jenisTagihan->nama_jenis ?? $t->jenis ?? 'Tagihan' }} ({{ $t->periode ?? '-' }})
                </p>

                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Tanggal: {{ \Carbon\Carbon::parse($t->tanggal_tagih)->format('d M Y') }}
                </p>
            </div>

            <span class="px-3 py-1 text-xs rounded-full
                    @if($t->status == 'lunas') bg-green-100 text-green-600
                    @elseif($t->status == 'cicilan') bg-yellow-100 text-yellow-600
                    @else bg-red-100 text-red-600 @endif">
                {{ strtoupper($t->status) }}
            </span>
        </div>

        <div class="text-sm mb-2">
            <span class="text-gray-600 dark:text-gray-300">Total:</span>
            <span class="font-bold text-gray-800 dark:text-white">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>

        <div class="text-sm mb-3">
            <span class="text-gray-600 dark:text-gray-300">Sisa Bayar:</span>
            <span class="font-bold text-red-600">
                Rp {{ number_format($sisa, 0, ',', '.') }}
            </span>
        </div>

        {{-- Progress Bar --}}
        <div class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-full bg-red-500 transition-all" style="width: {{ $persen }}%"></div>
        </div>
        <p class="text-[11px] mt-1 text-gray-500 dark:text-gray-300">Terbayar {{ $persen }}%</p>

        {{-- Tombol Bayar --}}
        <a href="{{ route('ortu.tagihan.show', $t->id) }}"
            class="mt-4 w-full inline-flex justify-center items-center gap-2 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white font-semibold text-sm transition">
            Bayar Sekarang
            <ion-icon name="arrow-forward-outline"></ion-icon>
        </a>

    </div>

    @empty
    <div class="text-center text-gray-500 dark:text-gray-300 py-10">
        <ion-icon name="checkmark-circle-outline" class="text-5xl text-green-500 mb-2"></ion-icon>
        <p>Tidak ada tagihan 🎉</p>
    </div>
    @endforelse

    {{-- PAGINATION --}}
    <div class="pb-8">
        {{ $tagihans->links() }}
    </div>
    
    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="mt-8 space-y-4">
        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="receipt-outline" class="text-indigo-500 text-xl"></ion-icon>
            Riwayat Pembayaran Terbaru
        </h2>

        @forelse($riwayat as $pay)
        @php
        $namaTagihan = $pay->tagihan->jenisTagihan->nama_jenis ?? $pay->tagihan->jenis ?? 'Tagihan';
        $status = $pay->status ?? 'pending';
        @endphp

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm p-4 transition hover:shadow-md">
            <div class="flex justify-between items-start gap-3">

                {{-- LEFT INFO --}}
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 dark:text-gray-100">
                        {{ $namaTagihan }}
                    </p>

                    <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                        <ion-icon name="time-outline" class="text-[15px]"></ion-icon>
                        {{ $pay->tanggal_bayar->translatedFormat('d M Y • H:i') }}
                    </p>
                </div>

                {{-- RIGHT PRICE & STATUS --}}
                <div class="text-right">
                    <p class="text-green-600 dark:text-green-400 font-bold text-sm">
                        Rp {{ number_format($pay->jumlah,0,',','.') }}
                    </p>

                    <span class="inline-flex items-center text-[10px] font-semibold mt-1 px-2 py-1 rounded-full
                    @if($status == 'berhasil') bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-300
                    @elseif($status == 'pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300
                    @else bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300
                    @endif">
                        {{ strtoupper($status) }}
                    </span>
                </div>

            </div>

            {{-- ACTION BUTTON --}}
            <div class="mt-3 flex justify-end">
                <a href="{{ route('ortu.tagihan.cetak', $pay->id) }}" target="_blank"
                    class="group relative flex items-center gap-2 px-3 py-2 rounded-lg 
        bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-[11px] font-semibold 
        shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all">

                    <ion-icon name="print-outline" class="text-base group-hover:rotate-12 transition-transform"></ion-icon>
                    Cetak Kwitansi

                    {{-- Glow effect --}}
                    <span class="absolute inset-0 rounded-lg bg-white/10 opacity-0 group-hover:opacity-100 transition"></span>
                </a>
            </div>

        </div>

        @empty
        <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-2">Belum ada riwayat pembayaran</p>
        @endforelse
    </div>


</div>
@endsection