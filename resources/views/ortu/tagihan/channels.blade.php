@extends('ortu.layouts.app')

@section('title', 'Pilih Metode Pembayaran')

@section('content')
<div class="p-5 space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-extrabold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <ion-icon name="wallet-outline" class="text-red-500 text-3xl"></ion-icon>
            Pilih Metode Pembayaran
        </h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Pilih salah satu metode pembayaran di bawah.
        </p>
    </div>

    {{-- 💳 BAYAR PAKAI SALDO SISWA --}}
    @php
    $saldo = $tagihan->siswa->saldo_tabungan ?? 0;
    $sisa = $tagihan->jumlah - $tagihan->dibayar;
    @endphp

    <div class="bg-yellow-50 dark:bg-yellow-900/30 p-4 rounded-xl border border-yellow-200 dark:border-yellow-700 shadow space-y-2">

        <p class="font-bold text-yellow-700 dark:text-yellow-300 text-sm">Bayar Pakai Saldo Siswa</p>

        <p class="text-xs text-gray-600 dark:text-gray-400">
            Saldo saat ini:
            <span class="font-semibold text-yellow-600 dark:text-yellow-300">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </span>
        </p>

        <p class="text-xs text-gray-600 dark:text-gray-400">
            Sisa tagihan:
            <span class="font-semibold text-red-600 dark:text-red-300">
                Rp {{ number_format($sisa, 0, ',', '.') }}
            </span>
        </p>

        <button id="openModalSaldo"
            class="w-full mt-2 py-2.5 rounded-lg bg-yellow-500 text-white font-semibold text-sm hover:bg-yellow-600 transition flex justify-center items-center gap-2">
            <ion-icon name="wallet-outline" class="text-lg"></ion-icon>
            Bayar Saldo
        </button>
    </div>
    {{-- MODAL BAYAR SALDO --}}
    <div id="modalSaldo" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden justify-center items-center">

        <div class="bg-white dark:bg-gray-800 w-full max-w-md mx-6 rounded-2xl shadow-2xl p-6 animate-[fadeIn_0.25s_ease-out]">

            <h3 class="text-lg font-extrabold text-gray-800 dark:text-gray-100 flex items-center gap-2 mb-4">
                <ion-icon name="cash-outline" class="text-yellow-500 text-2xl"></ion-icon>
                Pembayaran Saldo Siswa
            </h3>

            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">
                Masukkan nominal saldo yang ingin digunakan untuk melunasi atau mencicil tagihan ini.
            </p>

            @php
            $saldo = $tagihan->siswa->saldo_tabungan ?? 0;
            $sisa = $tagihan->jumlah - $tagihan->dibayar;
            @endphp

            <form id="formSaldo" action="{{ route('ortu.tagihan.pay', $tagihan->id) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="channel" value="saldo">

                <div>
                    <label class="text-xs font-medium text-gray-700 dark:text-gray-300">Nominal Pembayaran</label>
                    <input type="number"name="amount" value="{{ intval(min($saldo, $sisa)) }}" min="1000" max="{{ intval(min($saldo, $sisa)) }}" step="1" required
                        class="w-full mt-1 px-3 py-2 rounded-lg border dark:bg-gray-900 dark:border-gray-700 dark:text-white focus:ring-yellow-400 focus:border-yellow-400 text-sm">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                        Maksimal: Rp {{ number_format(min($saldo, $sisa), 0, ',', '.') }}
                    </p>
                </div>

                <button type="submit" id="btnSaldoSubmit"
                    class="w-full py-3 rounded-lg bg-yellow-500 text-white font-bold text-sm flex items-center justify-center gap-2 hover:bg-yellow-600 transition">
                    <span class="label">Konfirmasi Pembayaran</span>
                    <span class="loader hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                </button>
            </form>

            <button id="closeModalSaldo"
                class="w-full py-2 mt-3 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                Batal
            </button>

        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>


    @php
    $sisa = max(0, (int)$tagihan->jumlah - (int)$tagihan->dibayar);
    @endphp

    <a href="{{ route('ortu.tagihan.manual', ['tagihan' => $tagihan->id, 'amount' => $sisa]) }}"
        class="flex items-center justify-between bg-gray-50 dark:bg-gray-800 p-4 rounded-xl border border-gray-300 dark:border-gray-700 shadow hover:border-indigo-500 transition">
        <div class="flex items-center gap-3">
            <ion-icon name="cash-outline" class="text-indigo-500 text-3xl"></ion-icon>
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-200">Transfer Bank Manual</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Upload bukti pembayaran</p>
            </div>
        </div>
        <ion-icon name="chevron-forward-outline" class="text-gray-400 text-xl"></ion-icon>
    </a>


    {{-- Divider --}}
    <div class="flex items-center my-3">
        <span class="flex-1 h-[1px] bg-gray-300 dark:bg-gray-700"></span>
        <span class="px-3 text-xs text-gray-500 dark:text-gray-400">atau bayar via Tripay</span>
        <span class="flex-1 h-[1px] bg-gray-300 dark:bg-gray-700"></span>
    </div>

    {{-- Tripay Channels Grid --}}
    <div class="grid grid-cols-2 gap-4">
        @foreach($channels as $ch)
        @php
        $flat = (int) ($ch['fee_customer']['flat'] ?? 0);
        $percent = (float) ($ch['fee_customer']['percent'] ?? 0);
        $fee = $flat + ceil($amount * $percent / 100);
        $total = $amount + $fee;
        @endphp

        <form action="{{ route('ortu.tagihan.pay', $tagihan->id) }}" method="POST"
            class="group relative overflow-hidden rounded-xl p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            @csrf
            <input type="hidden" name="channel" value="{{ $ch['code'] }}">
            <input type="hidden" name="amount" value="{{ $amount }}">

            <div class="flex flex-col items-center text-center gap-3">
                <img src="{{ $ch['icon_url'] }}" class="h-12 object-contain group-hover:scale-110 transition" alt="logo">
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $ch['name'] }}</p>

                <span class="text-[10px] px-2 py-1 rounded-full bg-red-50 text-red-600 dark:bg-red-900 dark:text-red-300">
                    {{ strtoupper($ch['group']) }}
                </span>

                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                    Biaya Admin:
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">
                        Rp {{ number_format($fee, 0, ',', '.') }}
                    </span>
                </div>

                <div class="text-xs text-gray-600 dark:text-gray-400">
                    Total Bayar:
                    <span class="font-bold text-gray-800 dark:text-gray-100">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <span class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-500/10 opacity-0 group-hover:opacity-100 transition pointer-events-none"></span>
            <button type="submit" class="absolute inset-0"></button>
        </form>
        @endforeach
    </div>

</div>
<script>
    const modal = document.getElementById('modalSaldo');
    const openBtn = document.getElementById('openModalSaldo');
    const closeBtn = document.getElementById('closeModalSaldo');
    const submitBtn = document.getElementById('btnSaldoSubmit');
    const form = document.getElementById('formSaldo');

    openBtn.onclick = () => modal.classList.remove('hidden');
    closeBtn.onclick = () => modal.classList.add('hidden');

    modal.addEventListener('click', e => {
        if (e.target === modal) modal.classList.add('hidden');
    });

    // Loading saat submit
    form.addEventListener('submit', () => {
        submitBtn.querySelector('.label').classList.add('hidden');
        submitBtn.querySelector('.loader').classList.remove('hidden');
        submitBtn.setAttribute('disabled', true);
    });
</script>

@endsection