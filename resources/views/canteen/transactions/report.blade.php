@extends('layouts.canteen')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md">

    {{-- Header --}}
    <h2 class="text-2xl font-extrabold mb-6 text-green-700 dark:text-green-400 flex items-center gap-2">
        <ion-icon name="bar-chart-outline" class="text-2xl"></ion-icon>
        Laporan Transaksi Bulanan
    </h2>

    {{-- FILTER --}}
    <form method="GET" class="mb-6 flex flex-col sm:flex-row items-start sm:items-end gap-4">

        {{-- Filter Bulan --}}
        <div class="flex flex-col">
            <label class="font-medium text-gray-700 dark:text-gray-300 flex items-center gap-1 mb-1">
                <ion-icon name="calendar-outline"></ion-icon> Bulan
            </label>

            <input type="month"
                   name="month"
                   value="{{ $month }}"
                   class="border dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        {{-- Filter Kasir --}}
        @if($role === 'manager')
        {{-- Manager bisa memilih semua kasir --}}
        <div class="flex flex-col">
            <label class="font-medium text-gray-700 dark:text-gray-300 flex items-center gap-1 mb-1">
                <ion-icon name="id-card-outline"></ion-icon> Kasir
            </label>

            <select name="cashier_id"
                class="border dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 
                       rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500">

                <option value="">Semua Kasir</option>

                @foreach($cashiers as $k)
                <option value="{{ $k->id }}" {{ $filterCashier == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_staf }}
                </option>
                @endforeach
            </select>
        </div>

        @else
        {{-- Kasir hanya melihat transaksi miliknya --}}
        <input type="hidden" name="cashier_id" value="{{ auth('kantin')->id() }}">

        <div class="flex flex-col">
            <label class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kasir</label>
            <span class="px-3 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-sm font-semibold">
                {{ auth('kantin')->user()->nama_staf }}
            </span>
        </div>
        @endif

        {{-- Tombol Filter --}}
        <button type="submit"
            class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1 hover:bg-green-700 transition">
            <ion-icon name="search-outline"></ion-icon> Tampilkan
        </button>

        {{-- Export PDF --}}
        <a href="{{ route('kantin.transaksi.report.pdf', ['month' => $month, 'cashier_id' => $filterCashier]) }}"
            class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1 hover:bg-red-600 transition">
            <ion-icon name="document-outline"></ion-icon> PDF
        </a>

    </form>

    {{-- Ringkasan --}}
    <div class="mb-6 bg-green-50 dark:bg-green-900/40 border-l-4 border-green-600 p-4 rounded flex items-center gap-3">
        <ion-icon name="cash-outline" class="text-green-600 dark:text-green-400 text-2xl"></ion-icon>

        <div>
            <p class="font-semibold text-green-700 dark:text-green-400">
                Total Pendapatan:
                <span class="text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                Periode: {{ \Carbon\Carbon::parse($month.'-01')->translatedFormat('F Y') }}
            </p>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-md">
        <h3 class="font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
            <ion-icon name="trending-up-outline"></ion-icon> Grafik Penjualan Harian
        </h3>
        <canvas id="salesChart" height="120"></canvas>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm border dark:border-gray-700 rounded-lg overflow-hidden shadow-sm">

            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                <tr>
                    <th class="p-3 border dark:border-gray-700">Tanggal</th>
                    <th class="p-3 border dark:border-gray-700">Siswa</th>
                    <th class="p-3 border dark:border-gray-700">Kasir</th>
                    <th class="p-3 border dark:border-gray-700">Kantin</th>
                    <th class="p-3 border dark:border-gray-700 text-right">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $trx)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                    {{-- Tanggal --}}
                    <td class="p-3 border dark:border-gray-700">
                        <span class="inline-flex items-center gap-1">
                            <ion-icon name="calendar-outline"></ion-icon>
                            {{ $trx->created_at->format('d M Y') }}
                        </span>
                    </td>

                    {{-- Siswa --}}
                    <td class="p-3 border dark:border-gray-700">
                        <span class="inline-flex items-center gap-1">
                            <ion-icon name="person-circle-outline" class="text-green-600"></ion-icon>
                            {{ $trx->siswa->nama ?? '-' }}
                        </span>
                    </td>

                    {{-- Kasir --}}
                    <td class="p-3 border dark:border-gray-700">
                        <span class="inline-flex items-center gap-1">
                            <ion-icon name="id-card-outline" class="text-blue-600"></ion-icon>
                            {{ $trx->staff->nama_staf ?? '-' }}
                        </span>
                    </td>

                    {{-- Kantin --}}
                    <td class="p-3 border dark:border-gray-700">
                        <span class="inline-flex items-center gap-1">
                            <ion-icon name="restaurant-outline" class="text-orange-600"></ion-icon>
                            {{ $trx->canteen->nama ?? '-' }}
                        </span>
                    </td>

                    {{-- Total --}}
                    <td class="p-3 border dark:border-gray-700 text-right font-bold text-green-600 dark:text-green-400">
                        Rp {{ number_format($trx->total, 0, ',', '.') }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500 dark:text-gray-400">
                        Tidak ada transaksi pada bulan ini.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData->keys()) !!},
        datasets: [{
            label: 'Penjualan Harian',
            data: {!! json_encode($chartData->values()) !!},
            backgroundColor: 'rgba(22, 163, 74, 0.65)',
            borderRadius: 8,
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>

@endsection
