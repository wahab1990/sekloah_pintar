@extends('layouts.canteen')

@section('content')

<h2 class="text-xl font-bold mb-4">Tambah Barang Kantin</h2>

<form action="{{ route('kantin.barang.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">

    @csrf
    {{-- KODE BARANG --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Kode Barang</label>

        <input type="text"
            name="kode"
            value="{{ old('kode', $kodePreview) }}"
            class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600 font-mono"
            placeholder="Contoh: BRG-0001">

        @error('kode')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- NAMA BARANG --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Nama Barang</label>
        <input type="text"
            name="name"
            value="{{ old('name') }}"
            class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600"
            placeholder="Contoh: Roti Coklat">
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
            <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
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
            value="{{ old('price') }}"
            class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600"
            min="0"
            step="100"
            placeholder="Contoh: 3000">
        @error('price')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- STOK --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Stok</label>
        <input type="number"
            name="stock"
            value="{{ old('stock', 0) }}"
            class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600"
            min="0"
            step="1"
            placeholder="Contoh: 20">
        @error('stock')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- FOTO --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Foto Barang</label>

        <input type="file"
            name="image"
            class="w-full p-2 rounded border dark:bg-gray-700 dark:border-gray-600">

        <p class="text-xs text-gray-500 mt-1">Opsional. Maks 2MB. Format: JPG/PNG.</p>

        @error('image')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- TOMBOL --}}
    <div class="flex items-center gap-3">
        <button class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
            Simpan Barang
        </button>
        <a href="{{ route('kantin.barang.index') }}"
            class="text-sm text-gray-600 dark:text-gray-300 hover:underline">
            Batal
        </a>
    </div>
</form>

@endsection