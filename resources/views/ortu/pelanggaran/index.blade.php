@extends('ortu.layouts.app')

@section('title', 'Catatan Pelanggaran')

@section('content')
<div class="p-4 space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <ion-icon name="alert-circle-outline" class="text-red-500 text-2xl"></ion-icon>
            Catatan Pelanggaran
        </h2>
    </div>

    {{-- Ringkasan --}}
    @php
        $totalPoin = $pelanggaran->sum('poin');
        if ($totalPoin < 20) {
            $level = ['Hijau', 'bg-green-100 text-green-600', 'Aman ✅'];
        } elseif ($totalPoin < 40) {
            $level = ['Kuning', 'bg-yellow-100 text-yellow-600', 'Perlu Perhatian ⚠️'];
        } elseif ($totalPoin < 60) {
            $level = ['Oranye', 'bg-orange-100 text-orange-600', 'Pemanggilan Wali 🔔'];
        } else {
            $level = ['Merah', 'bg-red-100 text-red-600', 'Pembinaan Khusus 🚨'];
        }
    @endphp

    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow border border-gray-200 dark:border-gray-700">
        <p class="text-sm text-gray-500 dark:text-gray-400">Status Disiplin</p>
        <div class="flex justify-between items-center mt-2">
            <div>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $totalPoin }} Poin</p>
                <p class="text-xs text-gray-500 pt-1">{{ $siswa->nama }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $level[1] }}">
                {{ $level[0] }} — {{ $level[2] }}
            </span>
        </div>
    </div>

    {{-- Timeline Pelanggaran --}}
    @forelse($pelanggaran as $p)
    <div class="relative border-l-4 border-red-500 pl-4 pb-5">
        <div class="absolute -left-[9px] top-1 w-4 h-4 bg-red-500 rounded-full shadow"></div>

        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md border border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                    {{ $p->pelanggaran->nama_pelanggaran }}
                </p>
                <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-600">
                    {{ $p->poin }} Poin
                </span>
            </div>

            @if($p->catatan)
            <p class="text-xs mt-2 text-gray-600 dark:text-gray-300 italic">
                “{{ $p->catatan }}”
            </p>
            @endif

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex items-center gap-1">
                <ion-icon name="time-outline" class="text-base"></ion-icon>
                {{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y H:i') }}
            </p>
        </div>
    </div>

    @empty
    <div class="text-center py-10 opacity-70">
        <ion-icon name="shield-checkmark-outline" class="text-5xl text-green-500"></ion-icon>
        <p class="mt-2 text-gray-600 dark:text-gray-300">Tidak ada catatan pelanggaran 🎉</p>
    </div>
    @endforelse

</div>
@endsection
