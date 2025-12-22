@extends('ortu.layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="p-4 space-y-6">

    <!-- Header Transaksi -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2">
            Transaksi #{{ $transaction->id }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $transaction->created_at->format('d M Y H:i') }}
        </p>
        <p class="mt-1 text-gray-700 dark:text-gray-300">
            Kantin: <span class="font-semibold">{{ $transaction->canteen->nama ?? 'Kantin' }}</span>
        </p>
        @if($transaction->processed_by)
            <p class="text-gray-700 dark:text-gray-300">
                Diproses oleh: <span class="font-semibold">{{ $transaction->processed_by }}</span>
            </p>
        @endif
    </div>

    <!-- Detail Item -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <h3 class="text-md font-semibold text-gray-800 dark:text-gray-100 mb-3">Detail Item</h3>
        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($transaction->items as $item)
                <li class="flex justify-between py-2">
                    <div class="flex items-center gap-3">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/'.$item->product->image) }}" class="w-12 h-12 rounded-lg object-cover">
                        @else
                            <ion-icon name="fast-food-outline" class="text-2xl text-indigo-500"></ion-icon>
                        @endif
                        <div>
                            <p class="font-semibold">{{ $item->product->name ?? 'Produk' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->quantity }} x Rp {{ number_format($item->price,0,',','.') }}
                            </p>
                        </div>
                    </div>
                    <p class="font-bold text-gray-800 dark:text-gray-100">
                        Rp {{ number_format($item->subtotal,0,',','.') }}
                    </p>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Total -->
    <div class="bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500 text-white rounded-lg shadow p-4">
        <p class="text-sm">Total Transaksi</p>
        <h2 class="text-2xl font-bold">Rp {{ number_format($transaction->total,0,',','.') }}</h2>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-4">
        <a href="{{ route('riwayat') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon> Kembali
        </a>
    </div>

</div>
@endsection
