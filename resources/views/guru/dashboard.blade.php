@extends('guru.layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="p-4 space-y-8">

    {{-- 🧑‍🏫 HEADER GURU --}}
    @php
        $hour = now()->format('H');
        $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $roles = [];
        if ($guru->is_guru_mapel ?? false) $roles[] = 'Guru Mapel';
        if ($guru->is_wali_kelas ?? false) $roles[] = 'Wali Kelas';
        if ($guru->is_guru_ekskul ?? false) $roles[] = 'Guru Ekskul';
    @endphp

    <div class="rounded-2xl p-6 shadow-lg text-white bg-gradient-to-r from-indigo-500 to-purple-600 transition hover:shadow-xl hover:scale-[1.01] duration-300">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm opacity-90">{{ $greeting }}</p>
                <h2 class="text-2xl font-bold mt-1 drop-shadow-md">{{ $guru->nama }}</h2>
                <p class="text-sm mt-1 opacity-90">
                    {{ $guru->lembaga->nama ?? '-' }} —
                    <span class="font-semibold">{{ implode(', ', $roles) ?: 'Guru' }}</span>
                </p>
            </div>
            <ion-icon name="school-outline" class="text-5xl opacity-80"></ion-icon>
        </div>
    </div>

    {{-- ⚡ MENU CEPAT GURU --}}
    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3 text-center mt-4">
        @php
        $menus = [
            ['route'=>'guru.nilai','color'=>'blue','icon'=>'create-outline','label'=>'Nilai Mapel','show'=>$guru->is_guru_mapel ?? false],
            ['route'=>'guru.wali','color'=>'green','icon'=>'clipboard-outline','label'=>'Wali Kelas','show'=>$guru->is_wali_kelas ?? false],
            ['route'=>'guru.nilai.ekskul','color'=>'pink','icon'=>'football-outline','label'=>'Ekskul','show'=>$guru->is_guru_ekskul ?? false],
            ['route'=>'guru.absensi','color'=>'indigo','icon'=>'calendar-outline','label'=>'Absensi','show'=>true],
            ['route'=>'guru.profil','color'=>'purple','icon'=>'person-circle-outline','label'=>'Profil','show'=>true],
        ];
        @endphp

        @foreach($menus as $m)
        @if($m['show'])
        <a href="#"
           class="group flex flex-col items-center justify-center rounded-2xl p-3 shadow-md 
           bg-gradient-to-br from-{{ $m['color'] }}-500/10 to-{{ $m['color'] }}-600/10 
           hover:from-{{ $m['color'] }}-400 hover:to-{{ $m['color'] }}-500 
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
        @endif
        @endforeach
    </div>

    {{-- 📊 STATISTIK GURU --}}
    <div class="rounded-2xl p-6 bg-white dark:bg-gray-800 shadow-lg border border-gray-100 dark:border-gray-700 transition hover:shadow-xl duration-300">
        <h3 class="font-semibold text-gray-700 dark:text-gray-200 flex items-center gap-2 mb-4">
            <ion-icon name="bar-chart-outline" class="text-indigo-500 text-xl"></ion-icon>
            Statistik Mengajar
        </h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-center">
            <div class="p-3 bg-indigo-50 dark:bg-indigo-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Jumlah Siswa</p>
                <h3 class="text-xl font-bold text-indigo-600 dark:text-indigo-300">{{ $statistik['total_siswa'] ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-purple-50 dark:bg-purple-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Jumlah Mapel</p>
                <h3 class="text-xl font-bold text-purple-600 dark:text-purple-300">{{ $statistik['total_mapel'] ?? 0 }}</h3>
            </div>
            @if($guru->is_guru_mapel ?? false)
            <div class="p-3 bg-blue-50 dark:bg-blue-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Nilai Mapel</p>
                <h3 class="text-xl font-bold text-blue-600 dark:text-blue-300">{{ $statistik['total_nilai_mapel'] ?? 0 }}</h3>
            </div>
            @endif
            @if($guru->is_wali_kelas ?? false)
            <div class="p-3 bg-green-50 dark:bg-green-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Ko-Kurikuler</p>
                <h3 class="text-xl font-bold text-green-600 dark:text-green-300">{{ $statistik['total_nilai_ko'] ?? 0 }}</h3>
            </div>
            @endif
            @if($guru->is_guru_ekskul ?? false)
            <div class="p-3 bg-pink-50 dark:bg-pink-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Ekskul</p>
                <h3 class="text-xl font-bold text-pink-600 dark:text-pink-300">{{ $statistik['total_nilai_ekskul'] ?? 0 }}</h3>
            </div>
            @endif
            <div class="p-3 bg-yellow-50 dark:bg-yellow-900/40 rounded-xl shadow-sm">
                <p class="text-sm text-gray-600 dark:text-gray-400">Kelas Wali</p>
                <h3 class="text-base font-semibold text-yellow-600 dark:text-yellow-300">
                    {{ $statistik['kelas_wali'] ?? '—' }}
                </h3>
            </div>
        </div>
    </div>

    {{-- 🗓️ INFORMASI TAHUN AJARAN --}}
    <div class="rounded-2xl p-5 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-900 border border-indigo-100 dark:border-gray-700 shadow-md transition hover:shadow-lg hover:scale-[1.01] duration-300">
        <div class="flex items-center gap-3">
            <ion-icon name="information-circle-outline" class="text-indigo-500 text-3xl animate-pulse"></ion-icon>
            <div>
                <h4 class="font-semibold text-indigo-700 dark:text-indigo-300">Informasi Tahun Ajaran</h4>
                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                    Tahun Ajaran Aktif:
                    <b>{{ $tahunAjaranAktif->nama ?? 'Belum diatur' }}
                        ({{ ucfirst($tahunAjaranAktif->semester ?? '-') }})</b><br>
                    Gunakan menu di atas untuk menginput nilai sesuai peran Anda.
                </p>
            </div>
        </div>
    </div>

    {{-- 🧾 RIWAYAT PENILAIAN TERBARU --}}
    <div class="mt-8">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-gray-800 dark:text-gray-200 font-semibold flex items-center gap-2">
                <ion-icon name="document-text-outline" class="text-indigo-500"></ion-icon>
                Aktivitas Terbaru
            </h3>
            <a href="{{ route('guru.nilai') }}" class="text-indigo-500 text-xs hover:underline">Lihat Semua</a>
        </div>
        <ul class="space-y-3">
            @forelse($aktivitas ?? [] as $a)
            <li class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex justify-between items-center hover:shadow-md transition">
                <div>
                    <p class="font-semibold">{{ $a->judul ?? 'Penilaian Baru' }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $a->created_at->format('d M Y H:i') }}</p>
                </div>
                <p class="text-indigo-600 font-semibold">{{ $a->tipe ?? '' }}</p>
            </li>
            @empty
            <li class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3 text-gray-500 dark:text-gray-300 text-center text-sm">
                Belum ada aktivitas terbaru ✨
            </li>
            @endforelse
        </ul>
    </div>

</div>
@endsection
