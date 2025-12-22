@extends('layouts.canteen')

@section('content')
<div class="p-6 max-w-6xl mx-auto">

    {{-- ======================= --}}
    {{-- HEADER --}}
    {{-- ======================= --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-3">
                
                    <ion-icon name="receipt-outline" class="text-3xl text-green-600 dark:text-green-400"></ion-icon>
                

                <h1 class="text-3xl md:text-4xl font-extrabold 
                   bg-gradient-to-r from-green-600 via-emerald-500 to-green-600 
                   bg-clip-text text-transparent tracking-tight">
                    Riwayat Transaksi
                </h1>
            </div>

            <p class="text-gray-500 dark:text-gray-400 text-sm md:text-base ml-1">
                Semua transaksi yang dilakukan siswa di kantin kamu
            </p>
        </div>


        {{-- FILTER --}}
        <form method="GET"
            class="flex items-center gap-3 bg-white dark:bg-gray-800 px-4 py-2 rounded-xl shadow-lg border dark:border-gray-700">

            <div class="flex items-center gap-2">
                <ion-icon name="calendar-outline" class="text-green-500"></ion-icon>
                <input type="date" name="start"
                    value="{{ request('start', now()->startOfMonth()->toDateString()) }}"
                    class="rounded-lg px-3 py-1.5 text-sm border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-green-500" />
            </div>

            <span class="text-gray-500 dark:text-gray-400">s/d</span>

            <input type="date" name="end"
                value="{{ request('end', now()->toDateString()) }}"
                class="rounded-lg px-3 py-1.5 text-sm border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-green-500" />

            <button type="submit"
                class="flex items-center gap-1 px-4 py-1.5 text-sm font-semibold bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-md transition">
                <ion-icon name="search-outline"></ion-icon>
                Filter
            </button>
        </form>
    </div>



    {{-- ======================= --}}
    {{-- RINGKASAN --}}
    {{-- ======================= --}}
    <div class="grid md:grid-cols-2 gap-4 mb-6">
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-4 rounded-xl shadow-lg text-gray-700 dark:text-gray-200 flex items-center gap-3">
            <ion-icon name="cash-outline" class="text-3xl"></ion-icon>
            <div>
                <p class="text-sm opacity-90">Total Pendapatan</p>
                <h2 class="text-xl font-bold">Rp {{ number_format($transactions->sum('total'),0,',','.') }}</h2>
            </div>
        </div>

        <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-xl shadow-lg flex items-center gap-3">
            <ion-icon name="list-circle-outline" class="text-3xl text-green-500"></ion-icon>
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-300">Total Transaksi</p>
                <h2 class="text-xl font-bold text-gray-700 dark:text-gray-200">{{ $transactions->count() }} Transaksi</h2>
            </div>
        </div>
    </div>

    {{-- ======================= --}}
    {{-- DESKTOP TABLE --}}
    {{-- ======================= --}}
    <div class="hidden md:block mt-6">
        <div class="overflow-hidden rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">

            <table class="w-full text-sm table-auto">
                <thead>
                    <tr class="bg-gradient-to-r from-green-600 to-emerald-500 text-white">
                        <th class="py-4 px-5 text-left font-semibold">#</th>
                        <th class="py-4 px-5 text-left font-semibold">Tanggal</th>
                        <th class="py-4 px-5 text-left font-semibold">Siswa</th>
                        <th class="py-4 px-5 text-left font-semibold">Total</th>
                        <th class="py-4 px-5 text-left font-semibold">Metode</th>
                        <th class="py-4 px-5 text-left font-semibold">Kasir</th>
                        <th class="py-4 px-5 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-900">
                    @forelse($transactions as $trx)
                    <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                        {{-- ID --}}
                        <td class="py-4 px-5 font-semibold text-gray-700 dark:text-gray-300">
                            <span class="text-gray-400">#</span>{{ $trx->id }}
                        </td>

                        {{-- Tanggal --}}
                        <td class="py-4 px-5 text-gray-700 dark:text-gray-300">
                            <div class="flex items-center gap-2">
                                <ion-icon name="calendar-outline" class="text-gray-400"></ion-icon>
                                <span>{{ $trx->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </td>

                        {{-- Siswa --}}
                        <td class="py-4 px-5 text-gray-700 dark:text-gray-300">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                    <ion-icon name="person-outline" class="text-green-600 dark:text-green-300 text-lg"></ion-icon>
                                </div>
                                <span>{{ $trx->siswa->nama ?? '-' }}</span>
                            </div>
                        </td>

                        {{-- Total --}}
                        <td class="py-4 px-5 font-bold text-green-600 dark:text-green-400 whitespace-nowrap">
                            Rp {{ number_format($trx->total,0,',','.') }}
                        </td>

                        {{-- Metode --}}
                        <td class="py-4 px-5">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 shadow-sm">
                                <ion-icon name="card-outline" class="text-base"></ion-icon> Saldo
                            </span>
                        </td>

                        {{-- Kasir --}}
                        <td class="py-4 px-5 text-gray-700 dark:text-gray-300">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-900 flex items-center justify-center">
                                    <ion-icon name="laptop-outline" class="text-orange-500 text-lg"></ion-icon>
                                </div>
                                <span>{{ $trx->staff->nama_staf ?? '-' }}</span>
                            </div>
                        </td>

                        {{-- Aksi --}}
                        <td class="py-4 px-5 text-center">
                            <a href="{{ route('kantin.transaksi.show', $trx->id) }}"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-green-600 dark:text-green-400 font-semibold hover:bg-green-50 dark:hover:bg-green-900 transition">
                                <ion-icon name="barcode-outline"></ion-icon>
                                Detail
                            </a>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- ======================= --}}
    {{-- MOBILE CARDS --}}
    {{-- ======================= --}}
    <div class="grid gap-5 md:hidden mt-4">
        @forelse($transactions as $trx)
        <div class="p-4 rounded-2xl shadow-lg bg-white dark:bg-gray-800 border dark:border-gray-700 hover:shadow-xl transition">

            <div class="flex justify-between items-center mb-1">
                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                    <ion-icon name="calendar-outline"></ion-icon>
                    {{ $trx->created_at->format('d M Y H:i') }}
                </p>

                <span class="px-2 py-1 rounded-full text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 flex items-center gap-1">
                    <ion-icon name="card-outline"></ion-icon>Saldo
                </span>
            </div>

            <p class="text-xl font-bold text-green-600 dark:text-green-400 flex items-center gap-2 mt-1">
                <ion-icon name="wallet-outline"></ion-icon>
                Rp {{ number_format($trx->total,0,',','.') }}
            </p>

            <p class="text-sm text-gray-700 dark:text-gray-200 flex items-center gap-1 mt-1">
                <ion-icon name="person-circle-outline"></ion-icon>
                {{ $trx->siswa->nama ?? '-' }}
            </p>

            <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                <ion-icon name="cashier-outline"></ion-icon>
                Kasir: {{ $trx->staff->nama_staf ?? '-' }}
            </p>

            <a href="{{ route('kantin.transaksi.show', $trx->id) }}"
                class="text-green-600 dark:text-green-400 flex items-center gap-1 text-sm font-semibold mt-3 hover:underline">
                <ion-icon name="eye-outline"></ion-icon>
                Lihat Detail
            </a>

        </div>
        @empty
        <p class="text-center text-gray-500 dark:text-gray-400">Belum ada transaksi</p>
        @endforelse
    </div>



    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>

</div>
@endsection