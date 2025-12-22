@extends('ortu.layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<style>[x-cloak]{display:none !important}</style>

<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center gap-2">
        <ion-icon name="cash-outline" class="text-indigo-500 text-3xl"></ion-icon>
        <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100">Transfer Manual</h1>
    </div>

    <p class="text-sm text-gray-500 dark:text-gray-300">
        Silakan lakukan transfer ke rekening berikut, lalu upload bukti pembayaran.
    </p>

    @php
        $sisa = max(0, $tagihan->jumlah - $tagihan->dibayar);
        $nominal = $amount ?? $sisa;
    @endphp

    {{-- CARD REKENING --}}
    <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 space-y-4">
        
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Bank Tujuan</p>
            <p class="text-lg font-bold text-gray-800 dark:text-gray-100">
                {{ $yayasan->bank ?? 'BANK BELUM DISET' }}
            </p>
        </div>

        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Nomor Rekening</p>
            <button onclick="navigator.clipboard.writeText('{{ $yayasan->no_rekening }}')"
                class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 tracking-wide cursor-pointer transition">
                {{ $yayasan->no_rekening ?? '-' }}
            </button>
        </div>

        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Atas Nama</p>
            <p class="font-semibold text-gray-800 dark:text-gray-100">
                {{ $yayasan->atas_nama ?? '-' }}
            </p>
        </div>

        @if($yayasan->catatan_rekening)
        <div class="p-3 text-xs bg-yellow-50 dark:bg-yellow-900/30 rounded-lg border border-yellow-200 dark:border-yellow-700">
            <strong>Catatan:</strong> {{ $yayasan->catatan_rekening }}
        </div>
        @endif

    </div>


    {{-- FORM UPLOAD BUKTI --}}
    <form action="{{ route('ortu.tagihan.transfer.submit', $tagihan->id) }}"
          method="POST"
          enctype="multipart/form-data"
          x-data="{ loading:false, drag:false, preview:null }"
          @submit="loading = true"
          class="space-y-5">
        @csrf

        {{-- INPUT NOMINAL (DI DALAM FORM SEKARANG) --}}
        <div class="p-3 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-700 text-sm">
            <label class="text-xs font-medium text-gray-700 dark:text-gray-300">Nominal Transfer</label>
            <input type="number" name="amount"
                value="{{ $nominal }}"
                min="1000"
                max="{{ $sisa }}"
                required
                class="w-full px-3 py-2 rounded-lg border dark:bg-gray-800 dark:border-gray-700 dark:text-white focus:ring-indigo-400 focus:border-indigo-400 text-sm">
            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                Maksimal: Rp {{ number_format($sisa, 0, ',', '.') }}
            </p>
        </div>

        {{-- DRAG & DROP + PREVIEW --}}
        <div class="border-2 border-dashed rounded-xl p-6 text-center transition"
            :class="drag ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-gray-300 dark:border-gray-600'"
            @dragover.prevent="drag = true"
            @dragleave.prevent="drag = false"
            @drop.prevent="drag = false">

            <label class="cursor-pointer block">
                <input type="file" name="bukti" accept="image/*" required class="hidden"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">

                <template x-if="!preview">
                    <div>
                        <ion-icon name="cloud-upload-outline" class="text-4xl text-indigo-500 mb-2"></ion-icon>
                        <p class="text-sm text-gray-700 dark:text-gray-200 font-medium">Klik atau seret gambar ke sini</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG / PNG • Maks 2MB</p>
                    </div>
                </template>

                <img x-show="preview" x-cloak :src="preview" class="mx-auto max-h-48 rounded-lg shadow-md">
            </label>

        </div>

        {{-- SUBMIT --}}
        <button type="submit"
            class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold shadow-lg transition flex items-center justify-center gap-2 disabled:opacity-60"
            :disabled="loading">

            <span x-show="!loading" x-cloak>Upload & Konfirmasi Pembayaran</span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
                <ion-icon name="sync-outline" class="animate-spin text-xl"></ion-icon>
                Mengunggah...
            </span>
        </button>

    </form>

</div>
@endsection
