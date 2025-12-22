<x-siswa.layout title="Riwayat Transaksi">
    {{-- HEADER PAGE --}}
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-2">
            <ion-icon name="time-outline" class="text-[var(--warna-tema)] text-2xl"></ion-icon>
            <h2 class="text-lg font-bold text-gray-800">Riwayat Transaksi</h2>
        </div>

        <a href="{{ route('siswa.dashboard') }}"
            class="text-xs text-[var(--warna-tema)] font-semibold flex items-center gap-1 hover:underline">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali
        </a>
    </div>

    {{-- JIKA KOSONG --}}
    @if ($transaksi->isEmpty())
    <div class="bg-white rounded-2xl shadow-md p-8 text-center text-gray-500 border border-gray-100 fade-in">
        <ion-icon name="receipt-outline" class="text-4xl mb-2 text-gray-400"></ion-icon>
        <p class="font-medium text-sm">Belum ada transaksi pembayaran 🪙</p>
        <a href="{{ route('siswa.tagihan') }}"
            class="inline-flex items-center gap-1 text-[var(--warna-tema)] mt-3 text-sm font-semibold hover:underline">
            <ion-icon name="card-outline"></ion-icon> Bayar Sekarang
        </a>
    </div>
    @else
    {{-- DAFTAR TRANSAKSI --}}
    <div class="space-y-4">
        @foreach ($transaksi as $item)
        @php
        $statusColor = match($item->status) {
        'berhasil' => 'bg-green-100 text-green-700 border border-green-200',
        'pending' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
        'gagal' => 'bg-red-100 text-red-700 border border-red-200',
        default => 'bg-gray-100 text-gray-700 border border-gray-200',
        };

        $icon = match($item->metode) {
        'qris' => 'qr-code-outline',
        'transfer' => 'swap-horizontal-outline',
        'tunai' => 'cash-outline',
        'saldo' => 'wallet-outline',
        default => 'card-outline',
        };
        @endphp

        {{-- CARD TRANSAKSI --}}
        <a href="{{ route('siswa.transaksi.show', $item->id) }}"
            class="group block bg-white rounded-2xl shadow-md border border-gray-100 p-4 hover:shadow-xl">

            <div class="flex items-center justify-between gap-3">
                {{-- KIRI --}}
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-xl bg-[var(--warna-tema)]/10 text-[var(--warna-tema)] flex items-center justify-center">
                        <ion-icon name="{{ $icon }}" class="text-xl"></ion-icon>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 text-sm leading-tight">
                            {{ $item->tagihan->jenis ?? 'Pembayaran Sekolah' }}
                        </h3>

                        <p class="text-[12px] text-gray-500 mt-0.5 flex items-center gap-1">
                            <ion-icon name="calendar-outline" class="text-gray-400"></ion-icon>
                            {{ \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d M Y H:i') }}
                        </p>

                        <p class="text-[12px] text-gray-500 mt-0.5">
                            <ion-icon name="card-outline" class="text-gray-400 mr-1"></ion-icon>
                            {{ strtoupper($item->metode) }}
                        </p>

                        <p class="text-[13px] mt-1 font-bold text-[var(--warna-tema)]">
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </p>

                        @if($item->tagihan)
                        <p class="text-[11px] text-gray-400 italic mt-0.5">
                            Sisa tagihan:
                            <span class="font-medium text-red-500">
                                Rp {{ number_format($item->tagihan->jumlah - $item->tagihan->dibayar, 0, ',', '.') }}
                            </span>
                        </p>
                        @endif
                    </div>
                </div>

                {{-- STATUS --}}
                <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold {{ $statusColor }}">
                    <ion-icon
                        name="{{ $item->status === 'berhasil' ? 'checkmark-circle-outline' : ($item->status === 'pending' ? 'time-outline' : 'close-circle-outline') }}"
                        class="text-base"></ion-icon>
                    <span>{{ ucfirst($item->status) }}</span>
                </span>
            </div>

            {{-- GARIS PEMBATAS --}}
            <div class="mt-3 border-t border-dashed border-gray-200"></div>

            {{-- FOOTER INFO --}}
            <div class="flex justify-between items-center mt-2 text-[11px] text-gray-500">
                <div class="flex items-center gap-1">
                    <ion-icon name="pricetag-outline"></ion-icon>
                    Kode: <b class="text-gray-700">{{ $item->tagihan->kode_tagihan ?? '-' }}</b>
                </div>

                <div class="flex items-center gap-1.5 text-[11px] font-medium text-[var(--warna-tema)] 
     bg-gray-300 px-2.5 py-1 rounded-lg">
                    <ion-icon name="eye-outline" class="text-sm"></ion-icon>
                    <span>Detail</span>
                </div>

            </div>
        </a>
        @endforeach
    </div>
    @endif

    {{-- PAGINATION --}}
    <div class="mt-6 flex justify-center">
        {{ $transaksi->links('pagination::tailwind') }}
    </div>
</x-siswa.layout>