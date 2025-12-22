@extends('ortu.layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
<div class="p-4 space-y-8">

    {{-- 💰 SALDO ANAK --}}
    <div class="rounded-2xl p-6 shadow-lg text-white bg-gradient-to-r from-indigo-500 to-purple-600 transition hover:shadow-xl hover:scale-[1.01] duration-300">
        <p class="text-sm opacity-90">Saldo Anak</p>
        <h2 class="text-3xl font-bold mt-1 drop-shadow-md">
            Rp {{ number_format($siswa->saldo_tabungan ?? 0, 0, ',', '.') }}
        </h2>
        <p class="text-sm mt-1">
            {{ $siswa->nama ?? '-' }} <span class="opacity-90">({{ $siswa->kelas->nama_kelas ?? '-' }})</span>
        </p>
    </div>

    {{-- 🔔 TAGIHAN BELUM LUNAS --}}
    @if(($tagihanBelumLunas ?? 0) > 0)
    <div class="rounded-2xl p-5 shadow-lg bg-gradient-to-r from-red-500 to-pink-500 text-white transform transition hover:scale-[1.01] hover:shadow-xl duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Total Tagihan Belum Lunas</p>
                <h3 class="text-3xl font-extrabold mt-1 drop-shadow-sm">
                    Rp {{ number_format($tagihanBelumLunas, 0, ',', '.') }}
                </h3>
            </div>
            <ion-icon name="wallet-outline" class="text-5xl opacity-90"></ion-icon>
        </div>
        <a href="{{ route('ortu.tagihan.index') }}"
           class="mt-4 block text-center py-2.5 rounded-xl bg-white text-red-600 font-semibold text-sm shadow hover:bg-red-50 transition">
            Bayar Sekarang
            <ion-icon name="arrow-forward-outline" class="align-middle ml-1"></ion-icon>
        </a>
    </div>
    @endif

    {{-- ⚡ MENU CEPAT (STYLE LIVIN') --}}
    <div class="grid grid-cols-5 gap-3 text-center mt-4">
        @php
        $menus = [
            ['route'=>'ortu.absensi','color'=>'indigo','icon'=>'calendar-outline','label'=>'Absensi'],
            ['route'=>'ortu.tagihan.index','color'=>'red','icon'=>'card-outline','label'=>'Tagihan'],
            ['route'=>'ortu.izin.index','color'=>'green','icon'=>'bus-outline','label'=>'Perizinan'],
            ['route'=>'ortu.pelanggaran.index','color'=>'pink','icon'=>'warning-outline','label'=>'Pelanggaran'],
            ['route'=>'ortu.prestasi.index','color'=>'yellow','icon'=>'medal-outline','label'=>'Prestasi'],
        ];
        @endphp

        @foreach($menus as $m)
        <a href="{{ route($m['route']) }}"
           class="group flex flex-col items-center justify-center rounded-2xl p-3 shadow-md 
           bg-gradient-to-br from-{{ $m['color'] }}-500/10 to-{{ $m['color'] }}-600/10 
           hover:from-{{ $m['color'] }}-300 hover:to-{{ $m['color'] }}-400 
           transition-all duration-300 hover:scale-105">
            <div class="flex items-center justify-center w-12 h-12 rounded-full 
                bg-gradient-to-br from-{{ $m['color'] }}-500 to-{{ $m['color'] }}-700 
                text-white shadow-lg group-hover:shadow-{{ $m['color'] }}-400/50 transition">
                <ion-icon name="{{ $m['icon'] }}" class="text-2xl"></ion-icon>
            </div>
            <p class="mt-2 text-[11px] font-semibold text-gray-700 dark:text-gray-200 group-hover:text-white">
                {{ $m['label'] }}
            </p>
        </a>
        @endforeach
    </div>

    {{-- 🧭 STATUS DISIPLIN --}}
    <div class="rounded-2xl p-5 bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 shadow-lg border border-gray-200 dark:border-gray-700 transition hover:shadow-xl hover:scale-[1.01] duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Status Disiplin</p>
                <h3 class="mt-1 text-3xl font-extrabold text-gray-800 dark:text-gray-100">
                    {{ $totalPoin }} <span class="text-sm font-medium opacity-70">Poin</span>
                </h3>
            </div>
            <span class="flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-semibold shadow-sm {{ $level[1] }}">
                @switch($level[0])
                    @case('Hijau') <ion-icon name="leaf-outline"></ion-icon> @break
                    @case('Kuning') <ion-icon name="alert-circle-outline"></ion-icon> @break
                    @case('Oranye') <ion-icon name="warning-outline"></ion-icon> @break
                    @default <ion-icon name="flame-outline"></ion-icon>
                @endswitch
                {{ $level[0] }} — {{ $level[2] }}
            </span>
        </div>

        {{-- Progress Bar --}}
        @php
            $max = max(60, $totalPoin);
            $persen = min(100, ($totalPoin / $max) * 100);
            $warna = $totalPoin < 20 ? 'green' : ($totalPoin < 40 ? 'yellow' : ($totalPoin < 60 ? 'orange' : 'red'));
        @endphp

        <div class="mt-4 h-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-full bg-{{ $warna }}-500 rounded-full transition-all duration-500" style="width: {{ $persen }}%"></div>
        </div>

        <a href="{{ route('ortu.pelanggaran.index') }}"
           class="block mt-4 text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition">
            Lihat Detail Pelanggaran →
        </a>
    </div>

    {{-- ❤️ ITEM FAVORIT --}}
    <div>
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-gray-700 dark:text-gray-200 font-semibold flex items-center gap-2">
                <ion-icon name="heart-outline" class="text-indigo-500"></ion-icon>
                Item Terfavorit
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4 space-y-3">
            @if($favoriteItems->count() > 0)
                @foreach($favoriteItems->take(3) as $fav)
                <div class="flex items-center gap-4 border-b border-gray-100 dark:border-gray-700 pb-3 last:border-0">
                    @if($fav->product && $fav->product->image)
                        <img src="{{ asset('storage/'.$fav->product->image) }}" class="w-14 h-14 rounded-lg object-cover shadow-sm">
                    @else
                        <ion-icon name="fast-food-outline" class="text-4xl text-indigo-500"></ion-icon>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $fav->product->name ?? 'Produk' }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Dibeli {{ $fav->total_qty }}x</p>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-gray-500 dark:text-gray-300 text-center py-4">Belum ada item favorit 😋</p>
            @endif
        </div>
    </div>

    {{-- 🧾 TAGIHAN BELUM LUNAS --}}
    <div class="mt-8">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-gray-800 dark:text-gray-200 font-semibold flex items-center gap-2">
                <ion-icon name="alert-circle-outline" class="text-red-500 text-xl"></ion-icon>
                Tagihan Belum Lunas
            </h3>
            <a href="{{ route('ortu.tagihan.index') }}" class="text-red-500 text-xs font-medium hover:underline">Lihat Semua</a>
        </div>

        <div class="space-y-4">
            @forelse($siswa->tagihans()->where('status','!=','lunas')->latest()->take(3)->get() as $t)
                @php
                $total = (int) $t->jumlah;
                $bayar = (int) $t->dibayar;
                $persen = $total > 0 ? round(($bayar / $total) * 100) : 0;
                @endphp
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md border border-gray-100 dark:border-gray-700 transition hover:scale-[1.01] duration-300">
                    <div class="flex justify-between items-center mb-2">
                        <div>
                            <p class="font-semibold text-sm">{{ $t->jenis ?? 'Tagihan' }} ({{ $t->periode ?? '-' }})</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Sisa: <span class="text-red-500 font-semibold">Rp {{ number_format($total - $bayar, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <a href="{{ route('ortu.tagihan.show', $t->id) }}" class="text-xs px-3 py-1.5 rounded-full bg-red-500 hover:bg-red-600 text-white font-semibold shadow-sm transition">
                            Bayar
                        </a>
                    </div>
                    <div class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 transition-all" style="width: {{ $persen }}%"></div>
                    </div>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 mt-1">Terbayar {{ $persen }}%</p>
                </div>
            @empty
                <div class="text-gray-500 dark:text-gray-300 text-center py-4 text-sm">Tidak ada tagihan 🎉</div>
            @endforelse
        </div>
    </div>

    {{-- 💳 RIWAYAT TOP UP --}}
    <div class="mt-8">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-gray-700 dark:text-gray-200 font-semibold flex items-center gap-2">
                <ion-icon name="wallet-outline" class="text-indigo-500"></ion-icon>
                Riwayat Top Up
            </h3>
            <a href="{{ route('ortu.topup.history') }}" class="text-indigo-500 text-sm hover:underline">Lihat semua</a>
        </div>
        <ul class="space-y-3">
            @forelse($deposits->take(3) as $dep)
            <li class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex justify-between items-center hover:shadow-md transition">
                <div>
                    <p class="font-semibold">Top Up</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $dep->created_at->format('d M Y H:i') }}</p>
                </div>
                <p class="text-green-500 font-bold">+ Rp {{ number_format($dep->amount,0,',','.') }}</p>
            </li>
            @empty
            <li class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3 text-gray-500 dark:text-gray-300 text-center">
                Belum ada top up
            </li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
