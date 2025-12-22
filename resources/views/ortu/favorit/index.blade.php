@extends('ortu.layouts.app')

@section('title', 'Produk Favorit Anak')

@section('content')
<div class="p-4">
    <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">Produk Terfavorit</h2>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        @if($favoriteItems->count() > 0)
            <ul class="space-y-4">
                @foreach($favoriteItems as $fav)
                    <li class="flex items-center gap-4 border-b pb-3 last:border-0 dark:border-gray-700">
                        @if($fav->product && $fav->product->image)
                            <img src="{{ asset('storage/'.$fav->product->image) }}" class="w-16 h-16 rounded-lg object-cover">
                        @else
                            <ion-icon name="fast-food-outline" class="text-4xl text-indigo-500"></ion-icon>
                        @endif

                        <div class="flex-1">
                            <p class="text-lg font-bold text-gray-800 dark:text-gray-100">
                                {{ $fav->product->name ?? 'Produk' }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total dibeli: {{ $fav->total_qty }} kali
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">
                {{ $favoriteItems->links() }}
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-300 text-center">Belum ada item favorit</p>
        @endif
    </div>
</div>
@endsection
