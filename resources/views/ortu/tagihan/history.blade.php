@extends('ortu.layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="p-5 space-y-6">

    <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
        <ion-icon name="time-outline" class="text-red-500 text-2xl"></ion-icon>
        Riwayat Pembayaran
    </h1>

    @forelse($payments as $p)
    <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-center">
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-100">
                    {{ $p->tagihan->jenisTagihan->nama_jenis ?? $p->tagihan->jenis }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ $p->tagihan->siswa->nama }} • {{ $p->tanggal_bayar->format('d M Y') }}
                </p>
            </div>

            {{-- STATUS BADGE --}}
            <span class="text-xs px-3 py-1 rounded-full
                @if($p->status === 'berhasil') bg-green-100 text-green-600
                @elseif($p->status === 'pending') bg-yellow-100 text-yellow-600
                @else bg-red-100 text-red-600 @endif">
                {{ ucfirst($p->status) }}
            </span>
        </div>

        <div class="mt-3 text-sm text-gray-700 dark:text-gray-200">
            Total Bayar:
            <span class="font-bold text-gray-900 dark:text-gray-100">
                Rp {{ number_format($p->total_bayar, 0, ',', '.') }}
            </span>
        </div>

        @if($p->metode === 'saldo')
        <p class="text-xs text-yellow-600 dark:text-yellow-300 mt-2">
            Dibayar menggunakan saldo siswa
        </p>
        @else
        <a href="{{ $p->payment_url ?? '#' }}" target="_blank"
            class="text-xs text-indigo-500 hover:underline mt-2 block">
            Lihat Detail Pembayaran →
        </a>
        @endif
    </div>

    @empty
    <p class="text-center text-gray-500 dark:text-gray-400 mt-10">
        Belum ada riwayat pembayaran.
    </p>
    @endforelse

    <div>
        {{ $payments->links() }}
    </div>

</div>
@endsection
