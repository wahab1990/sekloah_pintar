@extends('layouts.canteen')

@section('content')
<div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-lg max-w-3xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-extrabold text-green-700 dark:text-green-400 flex items-center gap-2">
            <ion-icon name="document-text-outline" class="text-2xl"></ion-icon>
            Detail Transaksi #{{ $trx->id }}
        </h1>
        <span class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1">
            <ion-icon name="time-outline"></ion-icon>
            {{ $trx->created_at->format('d M Y H:i') }}
        </span>
    </div>

    {{-- Info transaksi --}}
    <div class="grid gap-3 mb-6 text-sm bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border dark:border-gray-700">
        <p class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
            <ion-icon name="person-circle-outline" class="text-green-600 dark:text-green-400"></ion-icon>
            <span class="font-semibold">Siswa:</span> {{ $trx->siswa->nama ?? '-' }}
        </p>
        <p class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
            <ion-icon name="id-card-outline" class="text-green-500"></ion-icon>            
            <span class="font-semibold">Kasir:</span> {{ $trx->staff->nama_staf ?? '-' }}
        </p>
        <p class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
            <ion-icon name="cash-outline" class="text-green-600 dark:text-green-400"></ion-icon>
            <span class="font-semibold">Total:</span>
            <span class="text-green-700 dark:text-green-400 font-bold">
                Rp {{ number_format($trx->total,0,',','.') }}
            </span>
        </p>
    </div>

    {{-- Detail item --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm border dark:border-gray-700 rounded-xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-green-50 dark:bg-green-900 text-left text-green-800 dark:text-green-300 font-semibold">
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Qty</th>
                    <th class="py-3 px-4">Harga</th>
                    <th class="py-3 px-4">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trx->items as $item)
                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <td class="py-3 px-4 flex items-center gap-2 text-gray-700 dark:text-gray-200">
                        <ion-icon name="cube-outline" class="text-gray-500 dark:text-gray-400"></ion-icon>
                        {{ $item->product->name ?? '-' }}
                    </td>
                    <td class="py-3 px-4 text-gray-700 dark:text-gray-200">{{ $item->quantity }}</td>
                    <td class="py-3 px-4 text-gray-700 dark:text-gray-200">
                        Rp {{ number_format($item->price,0,',','.') }}
                    </td>
                    <td class="py-3 px-4 font-semibold text-green-600 dark:text-green-400">
                        Rp {{ number_format($item->subtotal,0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tombol aksi --}}
    <div class="flex gap-3 mt-6">
        <a href="{{ route('kantin.transaksi.history') }}"
            class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium shadow-sm transition">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali
        </a>

        <a href="{{ route('kantin.transaksi.nota', $trx->id) }}" target="_blank"
            class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition">
            <ion-icon name="print-outline"></ion-icon> Cetak Nota
        </a>
    </div>
</div>
@endsection
