<!DOCTYPE html>
<html lang="id" class="h-full w-full">

<head>
    <meta charset="UTF-8">
    <title>Kantin POS</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Tailwind CDN (untuk testing / internal app) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body class="h-full w-full bg-gray-100 dark:bg-gray-900 overflow-hidden">
<div class="fixed bottom-6 left-6 z-50">
    <a href="{{ route('kantin.dashboard') }}"
       class="group flex items-center gap-2
              bg-gray-800 hover:bg-gray-900
              text-white px-4 py-3 rounded-full
              shadow-xl transition transform hover:scale-105 active:scale-95">

        <ion-icon name="arrow-back-outline"
                  class="text-2xl group-hover:-translate-x-1 transition"></ion-icon>

        <span class="text-sm font-semibold hidden sm:inline">
            Dashboard
        </span>
    </a>
</div>

    {{-- =========================
        FULLSCREEN WRAPPER
    ========================== --}}
    <div class="w-screen h-screen flex flex-col">

        {{-- =========================
            HEADER (OPTIONAL)
        ========================== --}}
        <header class="shrink-0 h-16 bg-green-600 text-white flex items-center px-6 shadow">
            <h1 class="text-lg font-bold">
                POS Kantin — {{ auth('kantin')->user()->canteen->nama }}
            </h1>
        </header>

        {{-- =========================
            MAIN CONTENT (FULL)
        ========================== --}}
        <main class="flex-1 overflow-y-auto p-6">
            <div class="flex flex-col gap-6">
                {{-- ===== PRODUK LIST BERDASARKAN KATEGORI (HANYA KANTIN LOGIN) ===== --}}
                <div class="flex-1 bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-6" x-data="{ activeTab: 'all' }">

                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-6 border-b pb-3 dark:border-gray-700">
                        <h2 class="text-xl font-bold text-green-700 dark:text-green-400 flex items-center gap-2">
                            <ion-icon name="fast-food-outline" class="text-2xl"></ion-icon>
                            Daftar Produk - <span class="text-gray-800 dark:text-gray-200">{{ auth('kantin')->user()->canteen->nama }}</span>
                        </h2>
                    </div>

                    {{-- Tabs + Scan --}}
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        {{-- Scan Barcode --}}
                        <div class="relative w-full md:w-72">
                            <ion-icon name="barcode-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></ion-icon>
                            <input type="text" id="barcode-product"
                                class="w-full border rounded-full pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-green-500 shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200"
                                placeholder="Scan / ketik kode produk">
                            <p id="barcode-error" class="hidden text-red-500 text-xs mt-1 flex items-center gap-1">
                                <ion-icon name="alert-circle-outline"></ion-icon> Produk tidak ditemukan.
                            </p>
                        </div>

                        {{-- Tabs kategori --}}
                        <div class="flex space-x-3 overflow-x-auto pb-1 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600">
                            {{-- Semua Produk --}}
                            <button @click="activeTab = 'all'"
                                class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold transition shadow-sm"
                                :class="activeTab === 'all'
                        ? 'bg-green-600 text-white shadow-md scale-105'
                        : 'bg-gray-100 dark:bg-gray-700 dark:text-gray-200 text-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600'">
                                <ion-icon name="grid-outline"></ion-icon>
                                Semua
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-500 text-white">
                                    {{ $products->count() }}
                                </span>
                            </button>

                            {{-- Per kategori --}}
                            @foreach($categories as $category)
                            <button @click="activeTab = '{{ $category->id }}'"
                                class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold transition shadow-sm"
                                :class="activeTab === '{{ $category->id }}'
                        ? 'bg-green-600 text-white shadow-md scale-105'
                        : 'bg-gray-100 dark:bg-gray-700 dark:text-gray-200 text-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600'">
                                <ion-icon name="pricetags-outline"></ion-icon>
                                {{ $category->name }}
                                <span class="text-xs px-2 py-0.5 rounded-full
                        {{ $products->where('category_id', $category->id)->count() > 0
                            ? 'bg-gray-500 text-white'
                            : 'bg-red-500 text-white' }}">
                                    {{ $products->where('category_id', $category->id)->count() }}
                                </span>
                            </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Semua Produk --}}
                    <div x-show="activeTab === 'all'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
                        @forelse($products as $produk)
                        <div class="group border rounded-xl overflow-hidden bg-white dark:bg-gray-800 shadow hover:shadow-lg hover:scale-105 transform transition cursor-pointer product-card relative"
                            data-id="{{ $produk->id }}"
                            data-name="{{ $produk->name }}"
                            data-price="{{ $produk->price }}"
                            data-stock="{{ $produk->stock }}"
                            data-code="{{ $produk->kode }}"
                            data-image="{{ $produk->image ? asset('storage/'.$produk->image) : asset('images/default-product.png') }}">

                            {{-- Badge stok --}}
                            <span class="absolute top-2 right-2 px-2 py-0.5 text-xs rounded-full font-semibold shadow
                    {{ $produk->stock <= 5 ? 'bg-red-500 text-white' : 'bg-green-600 text-white' }}">
                                <ion-icon name="cube-outline"></ion-icon> {{ $produk->stock }}
                            </span>

                            {{-- Gambar --}}
                            <img src="{{ $produk->image ? asset('storage/'.$produk->image) : asset('images/default-product.png') }}"
                                class="h-32 w-full object-cover bg-gray-100 dark:bg-gray-700 group-hover:opacity-90 transition">

                            {{-- Detail --}}
                            <div class="p-3">
                                <p class="font-semibold text-sm truncate text-gray-800 dark:text-gray-200">{{ $produk->name }}</p>
                                <p class="text-green-600 dark:text-green-400 font-bold text-sm mt-1 flex items-center gap-1">
                                    <ion-icon name="cash-outline"></ion-icon>
                                    Rp {{ number_format($produk->price,0,',','.') }}
                                </p>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 col-span-full text-center py-4">
                            Tidak ada produk tersedia di kantin ini.
                        </p>
                        @endforelse
                    </div>

                    {{-- Produk Per Kategori --}}
                    @foreach($categories as $category)
                    <div x-show="activeTab === '{{ $category->id }}'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
                        @forelse($products->where('category_id', $category->id) as $produk)
                        <div class="group border rounded-xl overflow-hidden bg-white dark:bg-gray-800 shadow hover:shadow-lg hover:scale-105 transform transition cursor-pointer product-card relative"
                            data-id="{{ $produk->id }}"
                            data-name="{{ $produk->name }}"
                            data-price="{{ $produk->price }}"
                            data-stock="{{ $produk->stock }}"
                            data-image="{{ $produk->image ? asset('storage/'.$produk->image) : asset('images/default-product.png') }}">

                            {{-- Badge stok --}}
                            <span class="absolute top-2 right-2 px-2 py-0.5 text-xs rounded-full font-semibold shadow
                    {{ $produk->stock <= 5 ? 'bg-red-500 text-white' : 'bg-green-600 text-white' }}">
                                <ion-icon name="cube-outline"></ion-icon> {{ $produk->stock }}
                            </span>

                            {{-- Gambar --}}
                            <img src="{{ $produk->image ? asset('storage/'.$produk->image) : asset('images/default-product.png') }}"
                                class="h-32 w-full object-cover bg-gray-100 dark:bg-gray-700 group-hover:opacity-90 transition">

                            {{-- Detail --}}
                            <div class="p-3">
                                <p class="font-semibold text-sm truncate text-gray-800 dark:text-gray-200">{{ $produk->name }}</p>
                                <p class="text-green-600 dark:text-green-400 font-bold text-sm mt-1 flex items-center gap-1">
                                    <ion-icon name="cash-outline"></ion-icon>
                                    Rp {{ number_format($produk->price,0,',','.') }}
                                </p>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 col-span-full text-center py-4">
                            Tidak ada produk pada kategori ini.
                        </p>
                        @endforelse
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ===== FLOATING CART BUTTON ===== --}}
            <div class="fixed bottom-6 right-6 z-50">
                <button onclick="toggleCart()"
                    class="relative group bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 
               text-white h-16 w-16 flex items-center justify-center rounded-full shadow-xl 
               focus:outline-none transition transform hover:scale-110 active:scale-95">
                    <ion-icon name="cart-outline" class="text-3xl group-hover:rotate-6 "></ion-icon>
                    <span id="cart-badge"
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-md">
                        0
                    </span>
                </button>
            </div>

            {{-- ===== CART SIDEBAR ===== --}}
            <div id="cart-sidebar"
                class="fixed inset-y-0 right-0 w-80 bg-white dark:bg-gray-900 shadow-2xl z-50 flex flex-col transform translate-x-full 
           transition-transform duration-300 ease-in-out rounded-l-2xl border-l dark:border-gray-700">
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-600 to-green-500 text-white rounded-tl-2xl">
                    <h2 class="text-lg font-bold flex items-center gap-2">
                        <ion-icon name="cart-outline" class="text-2xl"></ion-icon>
                        Keranjang Belanja
                    </h2>
                    <button onclick="toggleCart()" class="hover:bg-green-700/30 p-2 rounded-full transition">
                        <ion-icon name="close-outline" class="text-2xl"></ion-icon>
                    </button>
                </div>
                <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-2 text-sm">
                    <div class="text-center text-gray-400 dark:text-gray-500">
                        <ion-icon name="cart-outline" class="text-5xl mb-2"></ion-icon>
                        <p>Keranjang masih kosong</p>
                    </div>
                </div>
                <div class="border-t dark:border-gray-700 p-4 bg-gray-50 dark:bg-gray-800 rounded-bl-2xl">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">Total</span>
                        <span id="cart-total" class="text-xl font-bold text-green-700 dark:text-green-400">Rp 0</span>
                    </div>
                    <button type="button" id="pay-button"
                        class="w-full bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 
                   text-white py-3 rounded-xl text-lg font-bold shadow-lg flex items-center justify-center gap-2 transition">
                        <ion-icon name="card-outline" class="text-2xl"></ion-icon>
                        Pembayaran
                    </button>
                </div>
            </div>

            {{-- ===== MODAL PEMBAYARAN ===== --}}
            <div id="payment-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg w-96 max-w-full p-6 relative">

                    {{-- 🧾 Header --}}
                    <h3 class="text-xl font-bold mb-4 text-green-700 dark:text-green-400 flex items-center gap-2">
                        <ion-icon name="card-outline" class="text-2xl"></ion-icon>
                        Pembayaran
                    </h3>

                    {{-- === Area Scan Kamera === --}}
                    <div id="reader" class="hidden mt-4 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm"></div>

                    <button type="button" id="toggle-camera"
                        class="w-full mt-3 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white py-3 rounded-xl text-sm font-semibold shadow-md flex items-center justify-center gap-2 transition">
                        <ion-icon name="camera-outline" class="text-lg"></ion-icon>
                        <span>Scan dengan Kamera</span>
                    </button>

                    {{-- === Input NIS / Barcode Manual === --}}
                    <div class="relative mt-4">
                        <ion-icon name="qr-code-outline"
                            class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></ion-icon>
                        <input type="text" id="barcode-input"
                            class="w-full border border-gray-300 dark:border-gray-700 rounded-xl pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 shadow-sm transition placeholder-gray-400 dark:bg-gray-800 dark:text-gray-200"
                            placeholder="Scan barcode atau ketik NIS siswa..." autofocus>
                    </div>

                    <p id="nis-error" class="hidden text-red-600 text-xs mb-2 flex items-center gap-1">
                        <ion-icon name="alert-circle-outline"></ion-icon>
                        NIS tidak ditemukan.
                    </p>

                    {{-- Info Siswa --}}
                    <div id="student-info"
                        class="hidden mb-4 bg-white dark:bg-gray-800 shadow-md p-4 rounded-xl flex items-center gap-4 border border-gray-200 dark:border-gray-700 transition">
                        <img id="student-foto" src="{{ asset('images/default-student.png') }}"
                            class="h-14 w-14 rounded-full object-cover border-2 border-green-500 shadow-sm">
                        <div class="flex flex-col">
                            <p id="student-nama" class="font-bold text-gray-800 dark:text-gray-200 text-base">-</p>

                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-1">
                                <ion-icon name="school-outline" class="text-green-500 text-base"></ion-icon>
                                Kelas: <span id="student-kelas" class="font-medium text-gray-700 dark:text-gray-300">-</span>
                            </p>

                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-1">
                                <ion-icon name="wallet-outline" class="text-amber-500 text-base"></ion-icon>
                                Saldo: <span id="student-balance" class="font-semibold text-green-600 dark:text-green-400">Rp 0</span>
                            </p>

                            {{-- 🔒 Limit Harian --}}
                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-1 mt-1">
                                <ion-icon name="lock-closed-outline" class="text-indigo-500 text-base"></ion-icon>
                                Limit Harian: <span id="student-limit" class="font-semibold text-indigo-600 dark:text-indigo-400">Rp 0</span>
                            </p>

                            {{-- 📅 Terpakai Hari Ini --}}
                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-1 mt-1">
                                <ion-icon name="calendar-outline" class="text-purple-500 text-base"></ion-icon>
                                Terpakai Hari Ini: <span id="student-today" class="font-semibold text-purple-600 dark:text-purple-400">Rp 0</span>
                            </p>
                        </div>
                    </div>


                    {{-- ⚠️ Warning saldo / limit --}}
                    <div id="saldo-warning"
                        class="hidden mb-3 text-sm font-semibold flex items-center gap-2 p-3 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 shadow-sm">
                        <ion-icon name="alert-circle-outline" class="text-lg"></ion-icon>
                        <span>Saldo siswa tidak mencukupi!</span>
                    </div>

                    <div id="limit-warning"
                        class="hidden mb-3 text-sm font-semibold flex items-center gap-2 p-3 rounded-lg bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 shadow-sm">
                        <ion-icon name="warning-outline" class="text-lg"></ion-icon>
                        <span>Batas transaksi harian telah tercapai.</span>
                    </div>

                    {{-- 🔐 Section PIN --}}
                    <div id="pin-section" class="hidden mt-4 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-md">
                        <label for="pin-input" class="block text-sm font-semibold mb-2 dark:text-gray-200">
                            Masukkan PIN Siswa
                        </label>
                        <input type="password" id="pin-input" maxlength="6"
                            class="w-full border rounded-xl px-4 py-2 text-center text-lg tracking-widest font-bold focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        <p id="pin-error" class="hidden text-red-600 text-xs mt-2"></p>

                        <div class="grid grid-cols-3 gap-2 mt-4">
                            @for ($i = 1; $i <= 9; $i++)
                                <button type="button" onclick="pressKey('{{ $i }}')"
                                class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 py-3 rounded-lg text-lg font-bold">
                                {{ $i }}
                                </button>
                                @endfor
                                <button type="button" onclick="clearPin()"
                                    class="bg-yellow-400 hover:bg-yellow-500 py-3 rounded-lg font-bold">C</button>
                                <button type="button" onclick="pressKey('0')"
                                    class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 py-3 rounded-lg text-lg font-bold">0</button>
                                <button type="button" onclick="deleteKey()"
                                    class="bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-bold">⌫</button>
                        </div>
                    </div>

                    {{-- 🔘 Tombol aksi --}}
                    <div class="flex justify-between gap-3 mt-6">
                        <button type="button" onclick="closePayment()"
                            class="w-1/2 flex items-center justify-center gap-2 bg-gray-400 hover:bg-gray-500 text-white py-3 rounded-xl font-semibold shadow-md transition-all duration-200">
                            <ion-icon name="close-circle-outline" class="text-xl"></ion-icon>
                            Batal
                        </button>

                        <form method="POST" action="{{ route('kantin.transaksi.store') }}" class="w-1/2" id="checkout-form">
                            @csrf
                            <input type="hidden" name="siswa_id" id="form-student-id">
                            <input type="hidden" name="pin" id="form-student-pin">
                            <input type="hidden" name="items" id="form-items">

                            <button type="button" id="next-pay"
                                class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-3 rounded-xl font-bold shadow-lg transition-transform transform hover:scale-105">
                                <ion-icon name="cash-outline" class="text-xl"></ion-icon>
                                Bayar
                            </button>

                            <button type="submit" id="submit-pay"
                                class="hidden w-full flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white py-3 rounded-xl font-bold shadow-lg transition-transform transform hover:scale-105">
                                <ion-icon name="checkmark-done-circle-outline" class="text-xl"></ion-icon>
                                Konfirmasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    {{-- ⚙️ Script tambahan --}}


    {{-- Ionicons --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    {{-- AlpineJS --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        let cart = [];
        let cartOpen = false;

        // === Toggle Sidebar Keranjang ===
        function toggleCart() {
            const sidebar = document.getElementById('cart-sidebar');
            if (cartOpen) {
                sidebar.classList.add('translate-x-full');
                sidebar.classList.remove('translate-x-0');
            } else {
                sidebar.classList.remove('translate-x-full');
                sidebar.classList.add('translate-x-0');
            }
            cartOpen = !cartOpen;
        }

        // === Tambah produk ke keranjang ===
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const price = parseInt(this.dataset.price);
                const image = this.dataset.image;
                const existing = cart.find(item => item.id == id);

                if (existing) {
                    existing.qty++;
                } else {
                    cart.push({
                        id,
                        name,
                        price,
                        qty: 1,
                        image
                    });
                }
                renderCart();
            });
        });

        // === Render isi keranjang ===
        function renderCart() {
            const container = document.getElementById('cart-items');
            container.innerHTML = '';
            let total = 0,
                count = 0;

            if (cart.length === 0) {
                container.innerHTML = `<p class="text-gray-500">Keranjang masih kosong.</p>`;
            } else {
                cart.forEach((item, index) => {
                    const subtotal = item.price * item.qty;
                    total += subtotal;
                    count += item.qty;
                    container.innerHTML += `
                    <div class="flex items-center gap-2 border-b pb-2">
                        <img src="${item.image}" class="h-10 w-10 rounded object-cover">
                        <div class="flex-1">
                            <p class="font-semibold">${item.name}</p>
                            <p class="text-xs text-gray-500">Rp ${item.price.toLocaleString()} x ${item.qty}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button onclick="updateQty(${index},-1)" 
    class="px-2 rounded bg-gray-200 text-gray-800 hover:bg-gray-300 
           dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">-</button>

<span>${item.qty}</span>

<button onclick="updateQty(${index},1)" 
    class="px-2 rounded bg-gray-200 text-gray-800 hover:bg-gray-300 
           dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">+</button>

                        </div>
                        <p class="font-bold">Rp ${subtotal.toLocaleString()}</p>
                        <button class="ml-2 text-red-500" onclick="removeItem(${index})">✕</button>
                    </div>`;
                });
            }

            document.getElementById('cart-total').innerText = "Rp " + total.toLocaleString();
            document.getElementById('cart-badge').innerText = count;
            document.getElementById('form-items').value = JSON.stringify(cart);
        }

        function updateQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        // === Tombol Buka Modal Pembayaran ===
        document.getElementById('pay-button').addEventListener('click', () => {
            if (cart.length === 0) return alert("Keranjang kosong!");
            document.getElementById('payment-modal').classList.remove('hidden');
            document.getElementById('barcode-input').focus();
        });

        function closePayment() {
            document.getElementById('payment-modal').classList.add('hidden');
            document.getElementById('pin-section').classList.add('hidden');
            document.getElementById('next-pay').classList.remove('hidden');
            document.getElementById('submit-pay').classList.add('hidden');
            document.getElementById('pin-input').value = '';
            document.getElementById('pin-error').classList.add('hidden');
        }

        // === Scan barcode produk manual ===
        document.getElementById('barcode-product').addEventListener('change', function() {
            const code = this.value.trim();
            if (!code) return;

            const productCard = document.querySelector(`.product-card[data-code="${code}"]`);

            if (productCard) {
                const id = productCard.dataset.id;
                const name = productCard.dataset.name;
                const price = parseInt(productCard.dataset.price);
                const image = productCard.dataset.image;

                const existing = cart.find(item => item.id == id);
                if (existing) {
                    existing.qty++;
                } else {
                    cart.push({
                        id,
                        name,
                        price,
                        qty: 1,
                        image
                    });
                }
                renderCart();
                this.value = ''; // reset input
                document.getElementById('barcode-error').classList.add('hidden');
            } else {
                document.getElementById('barcode-error').classList.remove('hidden');
            }
        });

        // === Scan Barcode Kamera (Html5Qrcode) ===
        let html5QrCode = null;
        let cameraOpen = false;

        document.getElementById("toggle-camera").addEventListener("click", async () => {
            const reader = document.getElementById("reader");

            if (!cameraOpen) {
                reader.classList.remove("hidden");
                html5QrCode = new Html5Qrcode("reader");

                try {
                    const cameras = await Html5Qrcode.getCameras();
                    if (cameras && cameras.length) {
                        html5QrCode.start(
                            cameras[0].id, {
                                fps: 10,
                                qrbox: 250
                            },
                            nis => {
                                document.getElementById("barcode-input").value = nis;
                                document.getElementById("barcode-input").dispatchEvent(new Event("input"));
                                stopCamera();
                            }
                        );
                        cameraOpen = true;
                        document.getElementById("toggle-camera").textContent = "❌ Tutup Kamera";
                    }
                } catch (err) {
                    alert("Gagal membuka kamera: " + err);
                }
            } else {
                stopCamera();
            }
        });

        function stopCamera() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    document.getElementById("reader").classList.add("hidden");
                    document.getElementById("toggle-camera").innerHTML = `<ion-icon name="camera-outline" class="text-lg"></ion-icon> Scan dengan Kamera`;
                    cameraOpen = false;
                }).catch(err => console.error("Stop error:", err));
            }
        }

        // === Fetch Data Siswa dari API ===

        document.addEventListener("DOMContentLoaded", () => {
            const barcodeInput = document.getElementById("barcode-input");
            const nisError = document.getElementById("nis-error");
            const studentInfo = document.getElementById("student-info");
            const studentNama = document.getElementById("student-nama");
            const studentKelas = document.getElementById("student-kelas");
            const studentBalanceEl = document.getElementById("student-balance");
            const studentFoto = document.getElementById("student-foto");
            const hiddenId = document.getElementById("form-student-id");
            const studentLimit = document.getElementById("student-limit");
            const studentToday = document.getElementById("student-today");
            const limitWarning = document.getElementById("limit-warning");

            // Spinner animasi loading di input
            const spinner = document.createElement("div");
            spinner.className = "absolute right-3 top-1/2 -translate-y-1/2 hidden";
            spinner.innerHTML = `
        <svg class="animate-spin h-5 w-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>`;
            barcodeInput.parentNode.appendChild(spinner);

            let typingTimeout = null;

            barcodeInput.addEventListener("input", function() {
                clearTimeout(typingTimeout);
                const nis = this.value.trim();
                if (!nis) return;
                typingTimeout = setTimeout(() => fetchStudent(nis), 400);
            });

            async function fetchStudent(nis) {
                try {
                    spinner.classList.remove("hidden");
                    nisError.classList.add("hidden");
                    studentInfo.classList.add("hidden");
                    barcodeInput.classList.remove("border-green-500", "border-red-500");

                    const res = await fetch(`/api/student/nis/${nis}`, {
                        headers: {
                            "Accept": "application/json"
                        },
                    });
                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        return showError(json.message || "NIS tidak ditemukan.");
                    }

                    const data = json.data;
                    // 🧩 Isi elemen HTML
                    studentNama.textContent = data.nama;
                    studentKelas.textContent = data.kelas;
                    studentBalanceEl.textContent =
                        "Rp " + new Intl.NumberFormat("id-ID").format(data.balance);
                    studentFoto.src = data.foto;
                    hiddenId.value = data.id;

                    // 🧮 Tampilkan limit & total harian
                    studentLimit.textContent =
                        "Rp " + new Intl.NumberFormat("id-ID").format(data.daily_limit);
                    studentToday.textContent =
                        "Rp " + new Intl.NumberFormat("id-ID").format(data.today_total);

                    // 🚨 Cek apakah limit sudah tercapai
                    if (
                        data.daily_limit > 0 &&
                        data.today_total >= data.daily_limit
                    ) {
                        limitWarning.classList.remove("hidden");
                    } else {
                        limitWarning.classList.add("hidden");
                    }

                    studentInfo.classList.remove("hidden");
                    barcodeInput.classList.add("border-green-500");
                } catch (err) {
                    console.error("Fetch error:", err);
                    showError("⚠️ Gagal mengambil data dari server");
                } finally {
                    spinner.classList.add("hidden");
                }
            }

            function showError(message) {
                nisError.textContent = message;
                nisError.classList.remove("hidden");
                studentInfo.classList.add("hidden");
                hiddenId.value = "";
                barcodeInput.classList.add("border-red-500");
            }
        });

        // === Checkout & Validasi PIN + SALDO ===
        document.addEventListener("DOMContentLoaded", () => {
            const checkoutForm = document.getElementById("checkout-form");
            const nextPayBtn = document.getElementById("next-pay");
            const submitPayBtn = document.getElementById("submit-pay");
            const pinSection = document.getElementById("pin-section");
            const pinInput = document.getElementById("pin-input");
            const pinError = document.getElementById("pin-error");
            const saldoWarning = document.getElementById("saldo-warning");
            const limitWarning = document.getElementById("limit-warning"); // ← tambahkan baris ini!
            const studentBalanceEl = document.getElementById("student-balance");
            const formStudentId = document.getElementById("form-student-id");
            const formStudentPin = document.getElementById("form-student-pin");
            const formItems = document.getElementById("form-items");


            let currentNis = null;

            // STEP 1 → Klik Bayar
            nextPayBtn.addEventListener("click", function() {
                if (!formStudentId.value) {
                    alert("⚠️ Harap scan NIS siswa dulu.");
                    return;
                }

                let saldo = parseInt(studentBalanceEl.textContent.replace(/[^\d]/g, "")) || 0;
                let todaySpent = parseInt(document.getElementById("student-today").textContent.replace(/[^\d]/g, "")) || 0;
                let dailyLimit = parseInt(document.getElementById("student-limit").textContent.replace(/[^\d]/g, "")) || 0;
                let total = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);

                // Sembunyikan semua peringatan dulu
                saldoWarning.classList.add("hidden");
                limitWarning.classList.add("hidden");

                // 💰 Cek saldo cukup atau tidak
                if (saldo < total) {
                    saldoWarning.classList.remove("hidden");
                    return;
                }

                // 🔒 Cek apakah melebihi limit harian
                if (dailyLimit > 0 && (todaySpent + total) > dailyLimit) {
                    limitWarning.classList.remove("hidden");
                    return;
                }

                // Jika semua lolos → lanjut ke input PIN
                pinSection.classList.remove("hidden");
                nextPayBtn.classList.add("hidden");
                submitPayBtn.classList.remove("hidden");
                pinInput.focus();
                currentNis = document.getElementById("barcode-input").value.trim();
            });


            // STEP 2 → Submit transaksi
            checkoutForm.addEventListener("submit", async function(e) {
                e.preventDefault();

                const pin = pinInput.value.trim();
                if (pin.length < 4) {
                    pinError.textContent = "⚠️ PIN minimal 4 digit";
                    pinError.classList.remove("hidden");
                    return;
                }

                formStudentPin.value = pin;
                formItems.value = JSON.stringify(cart);

                try {
                    const res = await fetch(`/api/student/nis/${currentNis}/validate-pin`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            pin
                        })
                    });

                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        pinError.textContent = data.message || "❌ PIN salah, coba lagi.";
                        pinError.classList.remove("hidden");
                        return;
                    }

                    this.submit(); // submit form normal
                } catch (err) {
                    alert("⚠️ Gagal validasi PIN: " + err.message);
                }
            });
        });

        // === Keypad Functions ===
        function pressKey(num) {
            let pinInput = document.getElementById("pin-input");
            if (pinInput.value.length < 6) {
                pinInput.value += num;
                document.getElementById("form-student-pin").value = pinInput.value;
            }
        }

        function deleteKey() {
            let pinInput = document.getElementById("pin-input");
            pinInput.value = pinInput.value.slice(0, -1);
            document.getElementById("form-student-pin").value = pinInput.value;
        }

        function clearPin() {
            document.getElementById("pin-input").value = "";
            document.getElementById("form-student-pin").value = "";
        }
    </script>



    {{-- =========================
        SCRIPT ANDA (TETAP)
    ========================== --}}
    <script>
        // SELURUH SCRIPT ANDA TETAP
    </script>

</body>

</html>