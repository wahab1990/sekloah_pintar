@extends('ortu.layouts.app')

@section('title', 'Detail Tagihan')

@section('content')
<div class="p-4 space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-2 mb-3">
        <ion-icon name="receipt-outline" class="text-red-500 text-3xl"></ion-icon>
        <h1 class="text-lg font-bold text-gray-800 dark:text-gray-200">Detail Tagihan</h1>
    </div>

    @php
    $total = (int) $tagihan->jumlah;
    $bayar = (int) $tagihan->dibayar;
    $sisa = max(0, $total - $bayar);
    $persen = $total > 0 ? round(($bayar / $total) * 100) : 0;
    @endphp

    {{-- Card Ringkasan --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-md border border-gray-100 dark:border-gray-700">
        <p class="text-sm text-gray-500 dark:text-gray-300 mb-1">{{ $tagihan->jenisTagihan->nama_jenis ?? $tagihan->jenis ?? 'Tagihan' }}</p>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
            Rp {{ number_format($total, 0, ',', '.') }}
        </h2>

        <p class="text-sm mt-2 text-gray-500 dark:text-gray-400">Periode: {{ $tagihan->periode ?? '-' }}</p>
        <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal: {{ \Carbon\Carbon::parse($tagihan->tanggal_tagih)->format('d M Y') }}</p>

        {{-- Status --}}
        <span class="inline-block mt-3 px-3 py-1 text-xs rounded-full
            @if($tagihan->status == 'lunas') bg-green-100 text-green-600
            @elseif($tagihan->status == 'cicilan') bg-yellow-100 text-yellow-600
            @else bg-red-100 text-red-600 @endif">
            {{ strtoupper($tagihan->status) }}
        </span>

        {{-- Progress --}}
        <div class="mt-4">
            <div class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-red-500 transition-all" style="width: {{ $persen }}%"></div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">Terbayar {{ $persen }}%</p>
        </div>

        {{-- Sisa Pembayaran --}}
        <p class="mt-3 font-semibold text-red-600 text-base">
            Sisa Bayar: Rp {{ number_format($sisa, 0, ',', '.') }}
        </p>
    </div>
    @if(session('success'))
    <div class="flex items-start gap-3 p-3 rounded-xl bg-green-50 border border-green-200 text-green-700 dark:bg-green-900/30 dark:border-green-800 dark:text-green-300">
        <ion-icon name="checkmark-circle-outline" class="text-2xl"></ion-icon>
        <div>
            <p class="text-sm font-semibold">{{ session('success') }}</p>
            <p class="text-xs">Tagihan telah diperbarui dan saldo siswa telah dipotong.</p>
        </div>
    </div>
    @endif

    {{-- Form Pembayaran --}}
    <form action="{{ route('ortu.tagihan.channels', $tagihan->id) }}" method="GET" class="space-y-4">

        @if($tagihan->tipe === 'cicilan')
        <div>
            <label class="text-sm text-gray-600 dark:text-gray-300 font-medium">Nominal Pembayaran</label>

            <input type="number" name="amount" value="{{ $sisa }}"
                max="{{ $sisa }}" {{-- ✅ Batas maksimal --}}
                class="nominalInput w-full mt-1 px-4 py-2 rounded-lg border dark:bg-gray-800 dark:border-gray-700 dark:text-white focus:ring-red-400 focus:border-red-400"
                min="1000" required>

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                Minimal 1.000 & maksimal Rp {{ number_format($sisa, 0, ',', '.') }}.
            </p>
        </div>

        {{-- JS Validasi Prevent Input Lebih --}}
        <script>
            document.querySelector('.nominalInput').addEventListener('input', function() {
                let max = parseInt(this.max);
                let val = parseInt(this.value);
                if (val > max) this.value = max;
            });
        </script>
        @else

        <input type="hidden" name="amount" value="{{ $sisa }}">
        @endif

        {{-- Tombol Lanjut --}}
        <button type="submit"
            class="w-full py-3 rounded-xl bg-gradient-to-r from-red-500 to-pink-500 text-white font-semibold shadow-lg hover:scale-[1.02] transition flex items-center justify-center gap-2">
            Lanjutkan Pembayaran
            <ion-icon name="arrow-forward-outline"></ion-icon>
        </button>

    </form>
    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="mt-8 space-y-4">

        <h3 class="text-sm font-bold text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <ion-icon name="time-outline" class="text-red-500 text-lg"></ion-icon>
            Riwayat Pembayaran Tagihan Ini
        </h3>

        @forelse($riwayat as $p)
        <div class="group bg-white dark:bg-gray-800 p-5 rounded-xl shadow border border-gray-200 dark:border-gray-700 hover:shadow-lg hover:-translate-y-[2px] transition duration-200">

            <div class="flex items-center justify-between">

                {{-- Nominal --}}
                <p class="text-base font-bold text-gray-800 dark:text-gray-100">
                    Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                </p>

                {{-- Status --}}
                <span class="text-xs px-2.5 py-1.5 rounded-full font-semibold
                @if($p->status === 'berhasil') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300
                @elseif($p->status === 'pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300
                @else bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 @endif">
                    {{ ucfirst($p->status) }}
                </span>

            </div>

            {{-- Tanggal + Metode --}}
            <div class="mt-2 text-xs text-gray-600 dark:text-gray-400 flex items-center justify-between">

                <span class="flex items-center gap-1">
                    <ion-icon name="calendar-outline" class="text-[14px]"></ion-icon>
                    {{ $p->tanggal_bayar->format('d M Y • H:i') }}
                </span>

                <span class="flex items-center gap-1 uppercase font-medium text-xs">

                    @switch($p->metode)

                    @case('saldo')
                    <span class="inline-flex items-center gap-1 text-yellow-600 dark:text-yellow-300">
                        <ion-icon name="wallet-outline" class="text-lg"></ion-icon>
                        Saldo Siswa
                    </span>
                    @break

                    @case('transfer')
                    <span class="inline-flex items-center gap-1 text-gray-600 dark:text-gray-300">
                        <ion-icon name="cash-outline" class="text-lg"></ion-icon>
                        Transfer
                    </span>
                    @break

                    @case('qris')
                    <span class="inline-flex items-center gap-1 text-pink-600 dark:text-pink-300">
                        <ion-icon name="qr-code-outline" class="text-lg"></ion-icon>
                        QRIS
                    </span>
                    @break

                    @case('tripay')
                    <span class="inline-flex items-center gap-1 text-indigo-600 dark:text-indigo-300">
                        <ion-icon name="card-outline" class="text-lg"></ion-icon>
                        {{ strtoupper($p->channel ?? 'Tripay') }}
                    </span>
                    @break

                    @default
                    <span class="inline-flex items-center gap-1 text-gray-500">
                        <ion-icon name="help-circle-outline" class="text-lg"></ion-icon>
                        ?
                    </span>

                    @endswitch

                </span>


            </div>

            {{-- Jika Tripay / QRIS tampilkan tombol --}}
            @if($p->metode === 'tripay' && !empty($p->payment_url))
            <a href="{{ $p->payment_url }}" target="_blank"
                class="mt-3 flex items-center gap-1 text-xs text-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-300 hover:underline">
                <ion-icon name="open-outline"></ion-icon> Lihat Status Pembayaran
            </a>
            @endif

            {{-- Jika pembayaran berhasil tampilkan tombol cetak --}}
            @if($p->status === 'berhasil')
            <a href="{{ route('ortu.tagihan.cetak', $p->id) }}" target="_blank"
                class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-white bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-700 px-3 py-1.5 rounded-lg transition">
                <ion-icon name="print-outline" class="text-sm"></ion-icon> Cetak Kwitansi
            </a>
            @endif

        </div>
        @empty
        <p class="text-center text-sm text-gray-500 dark:text-gray-400 py-3">
            Belum ada pembayaran untuk tagihan ini.
        </p>
        @endforelse

    </div>


</div>
@endsection