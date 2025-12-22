@extends('layouts.canteen')

@section('content')

<h2 class="text-xl font-bold mb-4">Edit Barang Kantin</h2>

<form action="{{ route('kantin.barang.update', $product->id) }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">

    @csrf

    {{-- KODE BARANG --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Kode Barang</label>
        <input type="text" 
               name="kode" 
               value="{{ old('kode', $product->kode) }}"
               class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600 font-mono">
        @error('kode')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- NAMA --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Nama Barang</label>
        <input type="text" 
               name="name" 
               value="{{ old('name', $product->name) }}"
               class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600">
        @error('name')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- KATEGORI --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Kategori</label>
        <select name="category_id"
                class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $c)
            <option value="{{ $c->id }}"
                {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- HARGA --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Harga (Rp)</label>
        <input type="number" 
               name="price" 
               value="{{ old('price', $product->price) }}"
               class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600"
               min="0" step="100">
        @error('price')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- STOK --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Stok</label>
        <input type="number" 
               name="stock" 
               value="{{ old('stock', $product->stock) }}"
               class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600"
               min="0" step="1">
        @error('stock')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- FOTO --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Foto Barang</label>

        {{-- Preview Gambar --}}
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" 
                 class="h-20 w-20 object-cover rounded mb-2 shadow">
        @else
            <div class="h-20 w-20 rounded bg-gray-300 dark:bg-gray-700 flex items-center justify-center mb-2">
                <ion-icon name="image-outline" class="text-2xl"></ion-icon>
            </div>
        @endif

        <input type="file" 
               name="image"
               class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600">

        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti.</p>

        @error('image')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- TOMBOL --}}
    <div class="flex items-center gap-3">
        <button class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
            Update Barang
        </button>

        <a href="{{ route('kantin.barang.index') }}" 
           class="text-sm text-gray-600 dark:text-gray-300 hover:underline">
            Batal
        </a>
    </div>

</form>

@endsection
