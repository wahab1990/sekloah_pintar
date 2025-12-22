@extends('guru.layout')

@section('content')
<div class="p-6 max-w-6xl mx-auto text-gray-900 dark:text-gray-200 transition-all duration-300
    bg-white/95 dark:bg-[#1e293b] rounded-xl shadow-sm">

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <h2 class="text-2xl font-bold text-indigo-700 dark:text-indigo-300 flex items-center gap-2">
            <ion-icon name="football-outline" class="text-3xl text-purple-500"></ion-icon>
            Input Nilai Ekstrakurikuler
        </h2>
        <a href="{{ route('guru.dashboard') }}"
            class="text-sm text-indigo-600 hover:underline flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Dashboard
        </a>
    </div>

    <!-- ALERT SUCCESS -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 rounded-md mb-4 flex items-center gap-2 animate-fade-in shadow-sm">
        <ion-icon name="checkmark-circle-outline" class="text-green-500 text-xl"></ion-icon>
        {{ session('success') }}
    </div>
    @endif

    <!-- ALERT ERROR -->
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-md mb-4 flex items-center gap-2 animate-fade-in shadow-sm">
        <ion-icon name="alert-circle-outline" class="text-red-500 text-xl"></ion-icon>
        {{ $errors->first() }}
    </div>
    @endif

    <!-- FORM -->
    <form method="GET" class="mb-5">
        <div class="flex flex-col md:flex-row md:items-center md:gap-4">
            <label class="font-semibold text-gray-700 dark:text-gray-200 w-full md:w-40">
                Ekstrakurikuler:
            </label>

            <select name="ekskul_id"
                onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg p-2 w-full md:w-80 text-sm focus:ring-2 focus:ring-indigo-500">

                <option value="">-- Pilih Ekskul --</option>

                @foreach($ekskuls as $ek)
                <option value="{{ $ek->id }}"
                    {{ request('ekskul_id') == $ek->id ? 'selected' : '' }}>
                    {{ $ek->nama }}
                    — {{ $ek->lembaga?->jenis ?? '-' }}
                    | Kelas: {{ $ek->kelas?->nama_kelas ?? 'Semua' }}
                </option>
                @endforeach

            </select>
        </div>
    </form>


    <!-- ❗ Kalau belum pilih ekskul -->
    @if(!request('ekskul_id'))
    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-3 rounded-md">
        Silakan pilih ekstrakurikuler terlebih dahulu.
    </div>

    @else


    <!-- 🧠 FORM NILAI -->
    <form method="POST" action="{{ route('guru.nilai.ekskul.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="ekskul_id" value="{{ request('ekskul_id') }}">

        @if($siswas->count() > 0)
        <div class="overflow-x-auto mt-6 rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full text-sm bg-white">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                    <tr>
                        <th class="p-3 text-center w-10 font-semibold">No</th>
                        <th class="p-3 text-left font-semibold">Nama Siswa</th>
                        <th class="p-3 text-center w-24 font-semibold">Nilai</th>
                        <th class="p-3 text-center w-24 font-semibold">Predikat</th>
                        <th class="p-3 text-left font-semibold">Deskripsi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($siswas as $i => $s)
                    @php
                    $nilai = \App\Models\NilaiEkstrakurikuler::where([
                    'siswa_id' => $s->id,
                    'ekstrakurikuler_id' => request('ekskul_id'),
                    'tahun_ajaran_id' => $tahunAjaran,
                    'semester' => $semester
                    ])->first();
                    @endphp

                    <tr class="hover:bg-indigo-50 dark:hover:bg-gray-700/40 transition">
                        <td class="p-3 text-center text-gray-800 dark:text-gray-200">{{ $i + 1 }}</td>

                        <td class="p-3 font-medium text-gray-800 dark:text-gray-200 flex items-center gap-2">
                            <ion-icon name="person-circle-outline" class="text-indigo-500 dark:text-indigo-300 text-lg"></ion-icon>
                            {{ $s->nama }}
                        </td>

                        <td class="p-2 text-center">
                            <input type="number"
                                name="nilai[{{ $s->id }}][nilai]"
                                value="{{ $nilai->nilai ?? '' }}"
                                class="nilai border border-gray-300 dark:border-gray-600
                    bg-white dark:bg-gray-800 dark:text-gray-100 rounded-lg
                    w-20 text-center py-1.5"
                                min="0" max="100">
                        </td>

                        <td class="p-2 text-center">
                            <input type="text"
                                name="nilai[{{ $s->id }}][predikat]"
                                value="{{ $nilai->predikat ?? '' }}"
                                class="predikat border border-gray-300 dark:border-gray-600
                    bg-gray-100 dark:bg-gray-700 dark:text-gray-200
                    w-16 text-center uppercase py-1.5 font-semibold"
                                readonly maxlength="2">
                        </td>

                        <td class="p-2">
                            <input type="text"
                                name="nilai[{{ $s->id }}][deskripsi]"
                                value="{{ $nilai->deskripsi ?? '' }}"
                                class="deskripsi border border-gray-300 dark:border-gray-600
                    bg-gray-100 dark:bg-gray-700 dark:text-gray-200
                    w-full py-1.5 px-2"
                                readonly>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end mt-6">
            <button type="submit"
                class="flex items-center gap-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2.5 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <ion-icon name="save-outline" class="text-lg"></ion-icon>
                Simpan Nilai Ekskul
            </button>
        </div>
        @else
        <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-3 rounded-md mt-6">
            Belum ada siswa untuk lembaga ekstrakurikuler ini.
        </div>
        @endif
    </form>
    @endif
</div>
<style>
    /* ALERT */
    .dark .bg-blue-50 {
        background-color: #1e40af !important;
        color: #e0e7ff;
    }

    .dark .bg-yellow-50 {
        background-color: #665537 !important;
        color: #fff;
    }

    .dark .bg-green-50 {
        background-color: #064e3b !important;
        color: #d1fae5;
    }

    .dark .bg-red-50 {
        background-color: #7f1d1d !important;
        color: #fecaca;
    }

    /* SELECT INPUT */
    .dark select {
        background-color: #0f172a !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }

    /* TABLE */
    .dark table {
        background-color: #1e293b !important;
    }

    .dark thead {
        background-color: #4338ca !important;
    }

    .dark tbody td {
        color: #e2e8f0 !important;
    }
</style>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.5s ease-out;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const getPredikat = v => v >= 90 ? 'A' :
            v >= 80 ? 'B' :
            v >= 70 ? 'C' : 'D';

        const getDesk = v => v >= 90 ? 'Sangat aktif dan menunjukkan dedikasi tinggi.' :
            v >= 80 ? 'Aktif dan memiliki tanggung jawab baik.' :
            v >= 70 ? 'Cukup aktif dalam mengikuti kegiatan.' :
            'Kurang aktif, perlu motivasi untuk berpartisipasi.';

        document.querySelectorAll('.nilai').forEach(input => {
            input.addEventListener('input', () => {
                let nilai = parseInt(input.value);

                // Jika null/NaN → set 0
                if (isNaN(nilai)) nilai = 0;

                // Batas 0–100
                if (nilai > 100) nilai = 100;
                if (nilai < 0) nilai = 0;

                input.value = nilai;

                // Sesuaikan Predikat & Deskripsi otomatis
                let row = input.closest('tr');
                row.querySelector('.predikat').value = getPredikat(nilai);
                row.querySelector('.deskripsi').value = getDesk(nilai);
            });
        });

        // Buat predikat & deskripsi tidak bisa diubah manual
        document.querySelectorAll('.predikat, .deskripsi').forEach(e => {
            e.setAttribute('readonly', true);
            e.classList.add('bg-gray-100'); // Optional biar terlihat readonly
        });

    });
</script>

@endsection