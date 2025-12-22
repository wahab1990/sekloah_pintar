@extends('ortu.layouts.app')

@section('title', 'Prestasi Siswa')

@section('content')
<div class="p-4 space-y-6">

    {{-- 🔥 Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                <ion-icon name="trophy-outline" class="text-yellow-500 text-xl"></ion-icon>
                Prestasi Siswa
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Daftar prestasi dan penghargaan yang pernah diraih anak Anda.
            </p>
        </div>
        
    </div>

    {{-- 👦 Kartu Info Siswa --}}
    @if($selectedSiswa)
    <div class="p-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white rounded-2xl shadow-lg flex items-center gap-4">
        <img src="{{ $selectedSiswa->foto ? asset('storage/'.$selectedSiswa->foto) : asset('images/user.png') }}"
             class="w-16 h-16 rounded-full object-cover ring-2 ring-white shadow-md">
        <div>
            <p class="font-bold text-base leading-tight">{{ $selectedSiswa->nama }}</p>
            <p class="text-xs opacity-90">{{ $selectedSiswa->kelas->nama_kelas ?? '-' }}</p>
        </div>
    </div>
    @endif

    {{-- 🏆 Daftar Prestasi --}}
    @if($prestasi->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($prestasi as $p)
        <div class="group relative overflow-hidden p-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            
            {{-- Badge Poin --}}
            <div class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-bold text-white 
                @if($p->poin >= 25) bg-green-500
                @elseif($p->poin >= 15) bg-yellow-500
                @else bg-gray-400 @endif">
                +{{ $p->poin }} Poin
            </div>

            {{-- Judul & Tingkat --}}
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm leading-tight">
                        {{ $p->prestasi->nama_prestasi }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Tingkat : {{ $p->tingkat ?? 'Sekolah' }}
                    </p>
                </div>
                
            </div>

            {{-- Penghargaan --}}
            <div class="mt-3 text-xs flex items-center gap-2 text-gray-700 dark:text-gray-300">
                🏅 <span>{{ $p->penghargaan ?? '-' }}</span>
            </div>

            {{-- Keterangan --}}
            @if($p->keterangan)
            <p class="mt-2 text-[12px] italic text-gray-600 dark:text-gray-400">
                “{{ $p->keterangan }}”
            </p>
            @endif

            {{-- Tanggal --}}
            <p class="mt-3 text-[11px] text-gray-500 dark:text-gray-400">
                📆 {{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y') }}
            </p>
        </div>
        @endforeach
    </div>
    @else
    {{-- 🚫 Kosong --}}
    <div class="text-center py-14 text-gray-500 dark:text-gray-300">
        <ion-icon name="trophy-outline" class="text-6xl mb-3 opacity-40"></ion-icon>
        <p class="font-semibold text-sm">Belum ada prestasi yang tercatat 🎓</p>
        <p class="text-xs opacity-80 mt-1">Prestasi anak Anda akan muncul di sini.</p>
    </div>
    @endif

</div>
@endsection
