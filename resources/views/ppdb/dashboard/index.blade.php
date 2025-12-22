@extends('ppdb.layout')

@section('content')
{{-- HEADER --}}
<div class="bg-gradient-to-r from-green-600 via-green-500 to-emerald-600 
    dark:from-green-700 dark:via-green-600 dark:to-emerald-700 
    p-6 rounded-3xl shadow-xl text-white mb-6">

    <h2 class="text-xl font-extrabold tracking-wide">
        Pendaftaran Santri Baru
    </h2>

    <p class="text-xs text-white/90 mt-1 flex items-center gap-1">
        Halo, {{ $wali->nama }}  — Pantau dan lanjutkan proses pendaftaran anak Anda
    </p>

</div>

{{-- CTA --}}
<div class="flex justify-end mb-5">
    <a href="{{ route('ppdb.siswa.create') }}"
        class="flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-green-600 text-white
        px-4 py-2 rounded-full font-bold text-xs shadow-md hover:scale-105 active:scale-95 transition">
        <ion-icon name="add-outline"></ion-icon>
        Tambah Pendaftar
    </a>
</div>

@if($siswas->isEmpty())

{{-- EMPTY STATE --}}
<div class="bg-white dark:bg-gray-800 p-10 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 text-center">
    <ion-icon name="information-circle-outline" class="text-gray-400 dark:text-gray-500 text-6xl mb-3"></ion-icon>
    <p class="font-semibold text-gray-700 dark:text-gray-200">Belum ada pendaftaran</p>
    <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Silahkan tambah calon siswa</p>
</div>

@else

@foreach($siswas as $siswa)

<div class="bg-white dark:bg-gray-800 rounded-3xl p-5 shadow-lg border border-gray-100 dark:border-gray-700 mb-5 transition hover:-translate-y-1 hover:shadow-2xl">
    
    {{-- HEADER KARTU --}}
    <div class="flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-900 dark:text-white text-base">{{ $siswa->nama_lengkap }}</h3>
            <p class="text-[12px] text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                <ion-icon name="business-outline"></ion-icon>
                {{ $siswa->lembaga?->nama ?? '-' }}
            </p>
        </div>
        @include('ppdb.partials.status-badge-iconic', ['status' => $siswa->status])
    </div>

    {{-- PROGRESS BAR --}}
    @php
        $steps = [
            'baru' => 1,
            'proses_verifikasi' => 2,
            'tes' => 3,
            'lulus' => 4,
            'gagal' => 4,
            'daftar_ulang' => 5,
            'selesai' => 6,
        ];
        $stepNow = $steps[$siswa->status] ?? 1;
    @endphp

    <div class="mt-5">
        <div class="flex justify-between text-[12px] font-medium px-1 
            text-gray-600 dark:text-gray-300">
            <span>Form</span><span>Verifikasi</span><span>Tes</span><span>Hasil</span><span>Daftar Ulang</span><span>Selesai</span>
        </div>

        <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full mt-1 relative">
            <div class="h-2 bg-green-600 rounded-full transition-all"
                style="width: calc({{ $stepNow }} / 6 * 100%)"></div>
        </div>
    </div>

    {{-- STATUS --}}
    <p class="text-center mt-3 text-[12px] text-gray-600 dark:text-gray-300">
        Tahap:
        <strong class="text-gray-900 dark:text-white">
            {{ ucfirst(str_replace('_',' ', $siswa->status)) }}
        </strong>
    </p>

    {{-- AKSI --}}
<div class="mt-6 flex justify-center">
    @php
        $status = $siswa->status;
    @endphp

    {{-- STATUS: Baru --}}
    @if ($status === 'baru')
        <a href="{{ route('ppdb.siswa.edit', $siswa->id) }}"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                   bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                   text-xs font-semibold shadow-sm hover:shadow-md
                   hover:bg-blue-600 hover:text-white transition-all">
            <ion-icon name="create-outline" class="text-base"></ion-icon>
            Lengkapi Data
        </a>

    {{-- STATUS: Tes --}}
    @elseif ($status === 'tes')
        @if ($siswa->tanggal_tes && $siswa->waktu_tes)
            <a href="javascript:void(0)"
                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                       bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300
                       text-xs font-semibold shadow-sm animate-pulse">
                <ion-icon name="alarm-outline" class="text-base"></ion-icon>
                Tes: {{ $siswa->tanggal_tes->format('d M Y') }} - {{ $siswa->waktu_tes }}
            </a>
        @else
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                         bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300
                         text-xs font-semibold shadow-sm">
                <ion-icon name="file-tray-outline" class="text-base"></ion-icon>
                Menunggu Jadwal Tes
            </span>
        @endif

    {{-- STATUS: Lulus --}}
    @elseif ($status === 'lulus')
        <a href="javascript:void(0)"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                   bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                   text-xs font-semibold shadow-sm hover:shadow-md transition-all">
            <ion-icon name="checkmark-done-outline" class="text-base"></ion-icon>
            Lulus - Siap Daftar Ulang
        </a>

    {{-- STATUS: Daftar Ulang --}}
    @elseif ($status === 'daftar_ulang')
        <a href="javascript:void(0)"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                   bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300
                   text-xs font-semibold shadow-sm hover:bg-purple-600 hover:text-white
                   dark:hover:bg-purple-700 transition-all">
            <ion-icon name="refresh-outline" class="text-base"></ion-icon>
            Sedang Daftar Ulang
        </a>

    {{-- STATUS: Gagal --}}
    @elseif ($status === 'gagal')
        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                     bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300
                     text-xs font-semibold shadow-sm">
            <ion-icon name="close-circle-outline" class="text-base"></ion-icon>
            Tidak Lulus
        </span>

    {{-- STATUS: Selesai --}}
    @elseif ($status === 'selesai')
        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
                     bg-green-600 text-white dark:bg-green-700 dark:text-white
                     text-xs font-semibold shadow-md animate-pulse">
            <ion-icon name="ribbon-outline" class="text-base"></ion-icon>
            Selesai - Siswa Aktif!
        </span>
    @endif
</div>

</div>

@endforeach
@endif

@endsection
