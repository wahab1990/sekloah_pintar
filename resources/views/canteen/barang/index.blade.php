@extends('layouts.canteen')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

    <h2 class="text-2xl font-extrabold text-gray-800 dark:text-gray-100 tracking-wide">
        Master Data Barang
    </h2>

    <a href="{{ route('kantin.barang.create') }}"
        class="px-4 py-2 bg-theme text-white rounded-xl shadow-md hover:opacity-90 transition flex items-center gap-2">
        <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
        Tambah Barang
    </a>
</div>


{{-- 🔍 Search + Filter --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    {{-- Search --}}
    <div class="col-span-1">
        <div class="flex items-center gap-3 bg-white dark:bg-gray-800 px-4 py-3 rounded-xl shadow border border-gray-200 dark:border-gray-700">
            <ion-icon name="search-outline" class="text-2xl text-gray-500 dark:text-gray-300"></ion-icon>
            <input id="searchInput"
                type="text"
                placeholder="Cari barang..."
                class="w-full bg-transparent focus:outline-none text-gray-700 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500">
        </div>
    </div>

    {{-- Filter Kategori --}}
    <div>
        <select id="filterKategori"
            class="w-full px-4 py-3 rounded-xl shadow bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 focus:ring focus:ring-theme/40">
            <option value="">Semua Kategori</option>
            @foreach($products->pluck('category.name')->unique() as $cat)
            @if($cat)
            <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
            @endif
            @endforeach
        </select>
    </div>

    {{-- Filter Stok --}}
    <div>
        <select id="filterStok"
            class="w-full px-4 py-3 rounded-xl shadow bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 focus:ring focus:ring-theme/40">
            <option value="">Semua Stok</option>
            <option value="habis">Habis</option>
            <option value="limit">Hampir Habis (&lt;= 5)</option>
            <option value="ada">Tersedia</option>
        </select>
    </div>

</div>


{{-- ====================== --}}
{{-- TABLE DESKTOP VERSION --}}
{{-- ====================== --}}

<div class="hidden md:block">
    <table class="w-full bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <thead>
            <tr class="bg-gray-200 dark:bg-gray-700 text-left">
                <th class="p-3">Foto</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Stok</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody id="barangTable">
            @foreach ($products as $p)
            <tr class="barang-row border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                data-name="{{ strtolower($p->name) }}"
                data-category="{{ strtolower($p->category->name ?? '') }}"
                data-stock="{{ $p->stock }}">

                <td class="p-3">
                    @if($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}"
                        class="h-12 w-12 rounded object-cover shadow">
                    @else
                    <div class="h-12 w-12 bg-gray-300 dark:bg-gray-600 rounded flex items-center justify-center">
                        <ion-icon name="image-outline"></ion-icon>
                    </div>
                    @endif
                </td>

                <td class="p-3 font-semibold">{{ $p->name }}</td>
                <td class="p-3">{{ $p->category->name ?? '-' }}</td>
                <td class="p-3 font-mono text-theme">Rp {{ number_format($p->price) }}</td>
                <td class="p-3">
                    @if($p->stock == 0)
                    <span class="text-red-500 font-bold">Habis</span>
                    @elseif($p->stock <= 5)
                        <span class="text-yellow-500 font-semibold">Sisa {{ $p->stock }}</span>
                        @else
                        {{ $p->stock }}
                        @endif
                </td>

                <td class="p-3">
                    <div class="flex items-center gap-4">

                        <!-- Tombol Edit -->
                        <a href="{{ route('kantin.barang.edit', $p->id) }}"
                            class="text-blue-500 hover:text-blue-700 flex items-center text-xl transition">
                            <ion-icon name="create-outline"></ion-icon> 
                        </a>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('kantin.barang.destroy', $p->id) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus barang ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 flex items-center text-xl transition">
                                <ion-icon name="trash-outline"></ion-icon>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>


{{-- ====================== --}}
{{-- MOBILE CARD VERSION --}}
{{-- ====================== --}}

<div class="md:hidden grid grid-cols-1 gap-4" id="barangCardList">
    @foreach ($products as $p)
    <div class="barang-card p-4 rounded-xl shadow bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700"
        data-name="{{ strtolower($p->name) }}"
        data-category="{{ strtolower($p->category->name ?? '') }}"
        data-stock="{{ $p->stock }}">

        <div class="flex items-center gap-3">
            @if($p->image)
            <img src="{{ asset('storage/'.$p->image) }}" class="h-16 w-16 rounded-lg object-cover shadow">
            @else
            <div class="h-16 w-16 bg-gray-300 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                <ion-icon name="image-outline"></ion-icon>
            </div>
            @endif

            <div class="flex-1">
                <p class="font-bold text-lg">{{ $p->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-300">{{ $p->category->name ?? '-' }}</p>
                <p class="font-semibold text-theme mt-1">Rp {{ number_format($p->price) }}</p>

                {{-- stok --}}
                @if($p->stock == 0)
                <p class="text-red-500 font-bold text-sm">Habis</p>
                @elseif($p->stock <= 5)
                    <p class="text-yellow-400 font-bold text-sm">Sisa {{ $p->stock }}</p>
                    @else
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Stok: {{ $p->stock }}</p>
                    @endif
            </div>
        </div>

        <div class="flex items-center gap-4 mt-4 justify-end">
            <a href="{{ route('kantin.barang.edit', $p->id) }}"
                class="text-blue-500 flex items-center gap-1">
                <ion-icon name="create-outline"></ion-icon> Edit
            </a>

            <form action="{{ route('kantin.barang.destroy', $p->id) }}"
                method="POST"
                onsubmit="return confirm('Hapus barang ini?')">
                @csrf
                @method('DELETE')
                <button class="text-red-500 flex items-center gap-1">
                    <ion-icon name="trash-outline"></ion-icon> Hapus
                </button>
            </form>
        </div>


    </div>
    @endforeach
</div>


{{-- ====================== --}}
{{-- JAVASCRIPT REAL-TIME FILTER --}}
{{-- ====================== --}}

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const searchInput = document.getElementById("searchInput");
        const filterKategori = document.getElementById("filterKategori");
        const filterStok = document.getElementById("filterStok");

        const rows = document.querySelectorAll(".barang-row");
        const cards = document.querySelectorAll(".barang-card");

        function filterBarang() {
            const keyword = searchInput.value.toLowerCase();
            const kategori = filterKategori.value;
            const stokFilter = filterStok.value;

            [...rows, ...cards].forEach(item => {
                const name = item.dataset.name ?? "";
                const category = item.dataset.category ?? "";
                const stock = parseInt(item.dataset.stock ?? "0");

                let show = true;

                // Search filter
                if (!name.includes(keyword) && !category.includes(keyword)) {
                    show = false;
                }

                // Category filter
                if (kategori && category !== kategori) {
                    show = false;
                }

                // Stock filter
                if (stokFilter === "habis" && stock !== 0) show = false;
                if (stokFilter === "limit" && stock > 5) show = false;
                if (stokFilter === "ada" && stock <= 5) show = false;

                item.style.display = show ? "" : "none";
            });
        }

        searchInput.addEventListener("input", filterBarang);
        filterKategori.addEventListener("change", filterBarang);
        filterStok.addEventListener("change", filterBarang);
    });
</script>


@endsection