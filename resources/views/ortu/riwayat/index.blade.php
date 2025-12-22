@extends('ortu.layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="p-4 space-y-8">

    {{-- Judul --}}
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <ion-icon name="time-outline" class="text-indigo-500 text-xl"></ion-icon>
            Riwayat Transaksi
        </h2>
    </div>

    {{-- Daftar transaksi --}}
    <div class="space-y-4">
        @forelse($transactions as $trx)
            <a href="{{ route('ortu.riwayat.detail', $trx->id) }}"
                class="block bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-transparent hover:border-indigo-400 hover:shadow-md transition-all p-4">

                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-sm text-gray-800 dark:text-gray-100">
                            {{ $trx->canteen->nama ?? 'Kantin Sekolah' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $trx->created_at->format('d M Y • H:i') }}
                        </p>
                    </div>

                    <p class="text-red-500 font-bold text-sm">
                        - Rp {{ number_format($trx->total,0,',','.') }}
                    </p>
                </div>

                {{-- Tampilkan max 2 item --}}
                <ul class="mt-3 text-sm border-t border-gray-200 dark:border-gray-700 pt-2 space-y-1">
                    @foreach($trx->items->take(2) as $item)
                        <li class="flex justify-between text-gray-700 dark:text-gray-300">
                            <span>{{ $item->product->name ?? 'Produk' }} x {{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
                        </li>
                    @endforeach

                    @if($trx->items->count() > 2)
                        <li class="text-xs italic text-gray-400 dark:text-gray-500">
                            + {{ $trx->items->count() - 2 }} item lainnya
                        </li>
                    @endif
                </ul>

            </a>
        @empty
            <p class="text-center bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300 rounded-xl p-4">
                Belum ada transaksi.
            </p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6 pb-10">
        {{ $transactions->links() }}
    </div>

</div>
@endsection
