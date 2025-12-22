@extends('ortu.layouts.app')

@section('title', 'Perizinan Siswa')

@section('content')
<div class="p-4 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-2">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            <ion-icon name="log-out-outline" class="text-green-600 text-xl"></ion-icon>
            Perizinan Siswa
        </h2>
        <a href="{{ route('ortu.izin.create') }}"
           class="px-4 py-2 rounded-xl bg-green-600 text-white text-sm font-semibold shadow hover:shadow-md hover:bg-green-700 transition">
            + Ajukan Izin
        </a>
    </div>

    @forelse($izin as $i)
    <div class="rounded-2xl p-5 shadow-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:shadow-xl transition-all duration-300">

        <div class="flex justify-between items-start">
            <div>
                <p class="font-bold text-gray-800 dark:text-gray-100 text-sm">{{ $i->siswa->nama }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $i->siswa->kelas->nama_kelas ?? '-' }}</p>
            </div>

            <span class="text-xs px-3 py-1.5 rounded-full font-semibold flex items-center gap-1
                @if($i->status == 'menunggu') bg-amber-50 text-amber-700 border border-amber-300 dark:bg-amber-900/30 dark:text-amber-200
                @elseif($i->status == 'disetujui') bg-green-50 text-green-700 border border-green-300 dark:bg-green-900/30 dark:text-green-200
                @elseif($i->status == 'ditolak') bg-red-50 text-red-700 border border-red-300 dark:bg-red-900/30 dark:text-red-200
                @elseif($i->status == 'keluar') bg-blue-50 text-blue-700 border border-blue-300 dark:bg-blue-900/30 dark:text-blue-200
                @elseif($i->status == 'kembali') bg-emerald-50 text-emerald-700 border border-emerald-300 dark:bg-emerald-900/30 dark:text-emerald-200
                @endif">

                @switch($i->status)
                    @case('menunggu') <ion-icon name="time-outline"></ion-icon> @break
                    @case('disetujui') <ion-icon name="checkmark-circle-outline"></ion-icon> @break
                    @case('ditolak') <ion-icon name="close-circle-outline"></ion-icon> @break
                    @case('keluar') <ion-icon name="walk-outline"></ion-icon> @break
                    @case('kembali') <ion-icon name="home-outline"></ion-icon> @break
                @endswitch

                {{ ucfirst($i->status) }}
            </span>
        </div>

        <p class="mt-3 text-[13px] text-gray-700 dark:text-gray-300">{{ $i->alasan }}</p>

        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            🚗 {{ $i->wali_penjemput }} ({{ $i->hubungan_penjemput }})
        </p>

        <p class="mt-2 text-xs text-gray-600 dark:text-gray-400">
            🕒 Keluar: <b>{{ \Carbon\Carbon::parse($i->waktu_keluar)->translatedFormat('d F Y H:i') }}</b>
        </p>

        @if($i->waktu_kembali)
        <div class="mt-3 text-xs p-3 rounded-xl
            @if($i->terlambat) bg-red-50 border border-red-300 text-red-600 dark:bg-red-900/30 dark:border-red-700 dark:text-red-200
            @else bg-green-50 border border-green-300 text-green-700 dark:bg-green-900/30 dark:border-green-700 dark:text-green-200 @endif">

            🏡 Kembali: <b>{{ \Carbon\Carbon::parse($i->waktu_kembali)->translatedFormat('d F Y H:i') }}</b><br>
            🗓 Lama Izin: <b>{{ $i->lama_hari }} hari</b><br>

            @if($i->terlambat)
                ⚠️ Terlambat Kembali
            @else
                ✅ Tepat Waktu
            @endif
        </div>
        @endif

        @if($i->status == 'ditolak' && $i->catatan)
        <div class="mt-3 text-xs bg-red-50 dark:bg-red-900/30 border border-red-300 dark:border-red-700 text-red-600 dark:text-red-200 p-3 rounded-xl">
            ❗ <b>Catatan Pengasuh:</b> {{ $i->catatan }}
        </div>
        @endif

        <p class="mt-3 text-[10px] text-right text-gray-400 dark:text-gray-500">
            Diajukan {{ $i->created_at->diffForHumans() }}
        </p>
    </div>
    @empty
    <div class="text-center py-14 text-gray-500 dark:text-gray-300">
        <ion-icon name="walk-outline" class="text-6xl mb-3 opacity-50"></ion-icon>
        <p class="text-sm">Belum ada pengajuan izin.</p>
    </div>
    @endforelse

</div>
@endsection
