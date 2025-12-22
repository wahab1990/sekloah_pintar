<x-siswa.layout title="Detail Transaksi">
    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <ion-icon name="receipt-outline" class="text-[var(--warna-tema)] text-2xl"></ion-icon>
            Detail Transaksi
        </h2>
        <a href="{{ route('siswa.transaksi') }}"
           class="text-xs text-[var(--warna-tema)] font-semibold flex items-center gap-1 hover:underline">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali
        </a>
    </div>

    {{-- CARD DETAIL --}}
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-5 fade-in space-y-5">
        {{-- INFORMASI TAGIHAN --}}
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-3">
                <div class="bg-[var(--warna-tema)]/10 p-3 rounded-xl">
                    <ion-icon name="card-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">{{ $pembayaran->tagihan->jenis ?? 'Tagihan Sekolah' }}</h3>
                    <p class="text-xs text-gray-500">Kode: {{ $pembayaran->tagihan->kode_tagihan }}</p>
                </div>
            </div>

            <span class="px-3 py-1 rounded-full text-[11px] font-semibold
                {{ $pembayaran->status == 'berhasil'
                    ? 'bg-green-100 text-green-700 border border-green-200'
                    : ($pembayaran->status == 'pending'
                        ? 'bg-yellow-100 text-yellow-700 border border-yellow-200'
                        : 'bg-red-100 text-red-700 border border-red-200') }}">
                {{ ucfirst($pembayaran->status) }}
            </span>
        </div>

        {{-- DETAIL PEMBAYARAN --}}
        <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
            <div>
                <p>Nominal Pembayaran</p>
                <p class="font-semibold text-[var(--warna-tema)]">
                    Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p>Tanggal Pembayaran</p>
                <p class="font-semibold">
                    {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d M Y H:i') }}
                </p>
            </div>

            <div>
                <p>Metode Pembayaran</p>
                <div class="flex items-center gap-1 font-semibold text-gray-800">
                    @php
                        $icon = match($pembayaran->metode) {
                            'qris' => 'qr-code-outline',
                            'transfer' => 'swap-horizontal-outline',
                            'tunai' => 'cash-outline',
                            'saldo' => 'wallet-outline',
                            default => 'card-outline',
                        };
                    @endphp
                    <ion-icon name="{{ $icon }}" class="text-[var(--warna-tema)]"></ion-icon>
                    {{ strtoupper($pembayaran->metode) }}
                </div>
            </div>

            <div>
                <p>Status Tagihan</p>
                <p class="font-semibold capitalize">
                    {{ $pembayaran->tagihan->status ?? '-' }}
                </p>
            </div>
        </div>

        {{-- SISANYA --}}
        <div class="mt-2 bg-gray-50 border border-gray-100 rounded-xl p-3 text-sm text-gray-600">
            <p>Total Tagihan:
                <b class="text-gray-800">Rp {{ number_format($pembayaran->tagihan->jumlah, 0, ',', '.') }}</b>
            </p>
            <p>Dibayar:
                <b class="text-green-600">Rp {{ number_format($pembayaran->tagihan->dibayar, 0, ',', '.') }}</b>
            </p>
            <p>Sisa Tagihan:
                <b class="text-red-600">Rp {{ number_format($pembayaran->tagihan->jumlah - $pembayaran->tagihan->dibayar, 0, ',', '.') }}</b>
            </p>
        </div>

        {{-- QRIS / BUKTI TRANSFER --}}
        @if($pembayaran->bukti)
            <div class="text-center mt-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    {{ $pembayaran->metode == 'qris' ? 'QRIS Pembayaran' : 'Bukti Transfer' }}
                </h4>

                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 inline-block">
                    <img src="{{ asset('storage/'.$pembayaran->bukti) }}"
                         onerror="this.src='{{ $pembayaran->bukti }}'"
                         alt="Bukti Pembayaran"
                         class="w-48 h-48 object-contain mx-auto rounded-lg shadow-md">
                </div>

                <div class="flex justify-center gap-3 mt-4">
                    <a href="{{ asset('storage/'.$pembayaran->bukti) }}"
                       onerror="this.href='{{ $pembayaran->bukti }}'"
                       download="Bukti-{{ $pembayaran->tagihan->kode_tagihan }}.png"
                       class="inline-flex items-center gap-2 bg-[var(--warna-tema)] text-white px-4 py-2 rounded-lg text-xs font-semibold hover:opacity-90 transition">
                        <ion-icon name="download-outline"></ion-icon> Unduh Bukti
                    </a>

                    @if($pembayaran->metode === 'qris' && $pembayaran->status !== 'berhasil')
                        <a href="{{ $pembayaran->bukti }}" target="_blank"
                           class="inline-flex items-center gap-2 bg-yellow-500 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:opacity-90 transition">
                            <ion-icon name="qr-code-outline"></ion-icon> Buka QRIS
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- TIMELINE STATUS --}}
        <div class="mt-6">
            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-1">
                <ion-icon name="pulse-outline" class="text-[var(--warna-tema)]"></ion-icon>
                Riwayat Status
            </h4>
            <ul class="relative border-l-2 border-[var(--warna-tema)] pl-5 space-y-3 text-sm">
                <li class="flex items-start gap-2">
                    <ion-icon name="time-outline" class="text-yellow-500 text-base mt-0.5"></ion-icon>
                    <div>
                        <p class="font-semibold text-gray-800">Dibuat</p>
                        <p class="text-xs text-gray-500">{{ $pembayaran->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                </li>
                @if($pembayaran->status !== 'pending')
                <li class="flex items-start gap-2">
                    <ion-icon name="checkmark-circle-outline" class="text-green-500 text-base mt-0.5"></ion-icon>
                    <div>
                        <p class="font-semibold text-gray-800">Dikonfirmasi</p>
                        <p class="text-xs text-gray-500">{{ $pembayaran->updated_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                </li>
                @endif
                @if($pembayaran->status === 'berhasil')
                <li class="flex items-start gap-2">
                    <ion-icon name="sparkles-outline" class="text-[var(--warna-tema)] text-base mt-0.5"></ion-icon>
                    <div>
                        <p class="font-semibold text-gray-800">Tagihan Lunas</p>
                        <p class="text-xs text-gray-500">Pembayaran Anda telah dikonfirmasi sistem.</p>
                    </div>
                </li>
                @endif
            </ul>
        </div>
    </div>
</x-siswa.layout>
