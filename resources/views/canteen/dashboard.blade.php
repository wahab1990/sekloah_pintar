@extends('layouts.canteen')

@section('content')
@php
    $staff = auth('kantin')->user();
    $yayasan = \App\Models\Yayasan::first();
    $logo = ($yayasan && $yayasan->logo && file_exists(public_path('storage/'.$yayasan->logo)))
        ? asset('storage/' . $yayasan->logo)
        : null;
@endphp

{{-- Header Selamat Datang --}}
<div class="mb-6 bg-gradient-to-r from-emerald-500 to-green-600 text-white p-6 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-extrabold flex items-center gap-2">
        <ion-icon name="restaurant-outline" class="text-3xl"></ion-icon>
        Selamat Datang, {{ $staff->nama_staf ?? 'Staf Kantin' }}
    </h1>

    <p class="text-sm mt-2 text-emerald-100">
        Anda login sebagai
        <span class="font-semibold">{{ ucfirst($staff->jabatan) }}</span>
        di
        <span class="font-semibold text-yellow-200">
            {{ $staff->canteen->nama ?? 'Kantin Sekolah' }}
        </span>
    </p>

    @if($staff->canteen?->lokasi)
        <p class="text-xs mt-1 text-emerald-200 flex items-center gap-1">
            <ion-icon name="location-outline" class="text-base"></ion-icon>
            {{ $staff->canteen->lokasi }}
        </p>
    @endif
</div>


{{-- Informasi Yayasan --}}
@if($yayasan)
<div class="flex items-center gap-3 mt-4 mb-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow">
    @if($logo)
        <img src="{{ $logo }}" class="h-10 w-10 rounded-full object-cover ring-2 ring-[var(--warna-tema)] shadow">
    @else
        <ion-icon name="school-outline" class="text-3xl text-[var(--warna-tema)]"></ion-icon>
    @endif

    <div>
        <p class="font-bold text-gray-800 dark:text-gray-100">{{ $yayasan->nama }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $yayasan->alamat }}</p>
    </div>
</div>
@endif

{{-- Ringkasan --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Ringkasan Hari Ini --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-green-100 dark:bg-green-900 p-4 rounded-full flex items-center justify-center">
            <ion-icon name="cash-outline" class="text-3xl text-green-600 dark:text-green-400"></ion-icon>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 flex items-center gap-2">
                <ion-icon name="today-outline" class="text-lg text-green-500 dark:text-green-400"></ion-icon>
                Ringkasan Hari Ini
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Transaksi</p>
            <p class="text-2xl font-extrabold text-green-600 dark:text-green-400">
                Rp {{ number_format($todaySales,0,',','.') }}
            </p>
            <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah: {{ $todayCount }} transaksi</p>
        </div>
    </div>

    {{-- Ringkasan Bulan Ini --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 flex items-center gap-5 hover:shadow-md transition">
        <div class="bg-blue-100 dark:bg-blue-900 p-4 rounded-full flex items-center justify-center">
            <ion-icon name="calendar-outline" class="text-3xl text-blue-600 dark:text-blue-400"></ion-icon>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 flex items-center gap-2">
                <ion-icon name="stats-chart-outline" class="text-lg text-blue-500 dark:text-blue-400"></ion-icon>
                Ringkasan Bulan Ini
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Penjualan</p>
            <p class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                Rp {{ number_format($monthSales,0,',','.') }}
            </p>
            <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah: {{ $monthCount }} transaksi</p>
        </div>
    </div>
</div>

{{-- Produk Terlaris (Manager) --}}
@if($staff && $staff->jabatan === 'manager')
<div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
    <div class="flex items-center gap-3 mb-5">
        <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
            <ion-icon name="star-outline" class="text-2xl text-yellow-500 dark:text-yellow-400"></ion-icon>
        </div>
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Produk Terlaris</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($bestProducts as $p)
        <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4 shadow-sm flex items-center gap-4 hover:bg-yellow-50 dark:hover:bg-yellow-900/30 transition">
            @if(!empty($p->image))
                <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" 
                     class="w-14 h-14 rounded-lg object-cover shadow">
            @else
                <div class="w-14 h-14 bg-white dark:bg-gray-600 rounded-lg flex items-center justify-center shadow">
                    <ion-icon name="fast-food-outline" class="text-2xl text-yellow-600 dark:text-yellow-400"></ion-icon>
                </div>
            @endif

            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $p->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-1">
                    <ion-icon name="cart-outline" class="text-base text-gray-400 dark:text-gray-300"></ion-icon>
                    Terjual: {{ $p->total_sold }}
                </p>
            </div>
        </div>
        @empty
        <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada data penjualan</p>
        @endforelse
    </div>
</div>
@endif

{{-- Grafik Penjualan (Manager) --}}
@if($staff && $staff->jabatan === 'manager')
<div class="mt-8 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                <ion-icon name="bar-chart-outline" class="text-2xl text-purple-600 dark:text-purple-400"></ion-icon>
            </div>
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Grafik Penjualan</h2>
        </div>
        <select id="chartFilter" class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-lg px-3 py-1 text-sm focus:ring-2 focus:ring-purple-500 dark:text-gray-200">
            <option value="daily">Harian</option>
            <option value="weekly" selected>Mingguan</option>
            <option value="monthly">Bulanan</option>
        </select>
    </div>

    <canvas id="salesChart" height="120"></canvas>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dailyLabels = @json($dailyLabels);
    const dailyData = @json($dailyData);
    const weeklyLabels = @json($weeklyLabels);
    const weeklyData = @json($weeklyData);
    const monthlyLabels = @json($monthlyLabels);
    const monthlyData = @json($monthlyData);

    const ctx = document.getElementById('salesChart').getContext('2d');

    function getChartColors() {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            text: isDark ? '#d1d5db' : '#374151',
            grid: isDark ? '#4b5563' : '#e5e7eb'
        };
    }

    let colors = getChartColors();
    let salesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: weeklyData,
                backgroundColor: '#4f46e5',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { ticks: { color: colors.text }, grid: { color: colors.grid } },
                y: {
                    ticks: {
                        color: colors.text,
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: { color: colors.grid },
                    beginAtZero: true
                }
            }
        }
    });

    // Update chart saat toggle dark mode
    document.getElementById('dark-toggle')?.addEventListener('click', () => {
        colors = getChartColors();
        salesChart.options.scales.x.ticks.color = colors.text;
        salesChart.options.scales.x.grid.color = colors.grid;
        salesChart.options.scales.y.ticks.color = colors.text;
        salesChart.options.scales.y.grid.color = colors.grid;
        salesChart.update();
    });
</script>
@endif
@endsection
