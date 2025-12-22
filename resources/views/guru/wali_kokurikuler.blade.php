@extends('guru.layout')

@section('content')
<div class="p-4 md:p-6 text-gray-900 dark:text-gray-200 transition-all duration-300">

    <!-- 🧾 Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-indigo-700 dark:text-indigo-400 flex items-center gap-2">
            <ion-icon name="sparkles-outline" class="text-indigo-500 text-3xl"></ion-icon>
            Penilaian Wali Kelas
        </h2>
        <a href="{{ route('guru.dashboard') }}"
            class="flex items-center gap-1 text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Dashboard
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="flex items-center gap-2 p-3 mb-4 text-green-800 dark:text-green-100 bg-green-100 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg shadow-sm">
        <ion-icon name="checkmark-circle-outline" class="text-green-500 dark:text-green-300 text-xl"></ion-icon>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="flex items-center gap-2 p-3 mb-4 text-red-800 dark:text-red-100 bg-red-100 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg shadow-sm">
        <ion-icon name="alert-circle-outline" class="text-red-500 dark:text-red-300 text-xl"></ion-icon>
        <span>{{ $errors->first() }}</span>
    </div>
    @endif

    @if(!$kelas)
    <div class="flex items-center gap-2 p-4 bg-yellow-100 dark:bg-yellow-900 border border-yellow-300 dark:border-yellow-700 text-yellow-800 dark:text-yellow-200 rounded-lg shadow-sm">
        <ion-icon name="alert-circle-outline"></ion-icon>
        Anda belum terdaftar sebagai <b>Wali Kelas</b>.
    </div>
    @else

    <!-- Info Kelas -->
    <div class="bg-indigo-50 dark:bg-gray-800 border-l-4 border-indigo-400 dark:border-indigo-600 p-4 mb-5 rounded-md">
        <p><b>Kelas:</b> {{ $kelas->nama_kelas }}</p>
        <p><b>Jumlah Siswa:</b> {{ $siswas->count() }}</p>
    </div>

    <form action="{{ route('guru.wali.simpan') }}" method="POST">
        @csrf

        <div class="space-y-10">
            @foreach($siswas as $i => $s)
            <div class="border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden bg-white dark:bg-[#1e293b]">

                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-800 dark:to-purple-900 text-white px-4 py-3 flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <ion-icon name="person-circle-outline" class="text-2xl"></ion-icon>
                        <h3 class="font-semibold truncate">{{ $s->nama }}</h3>
                    </div>
                    <span class="text-xs opacity-80">No: {{ $i + 1 }}</span>
                </div>

                <div class="p-4 sm:p-5 space-y-6">

                    {{-- MADIN --}}
                    @if($jenisLembaga === 'madin')
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-900 border border-indigo-200 dark:border-gray-700 rounded-xl p-4">
                        <h4 class="font-semibold text-indigo-700 dark:text-indigo-300 mb-3 flex items-center gap-2">
                            <ion-icon name="heart-outline"></ion-icon> Akhlak & Kepribadian
                        </h4>

                        <table class="w-full text-xs border border-gray-300 dark:border-gray-700">
                            <thead class="bg-indigo-600 dark:bg-indigo-700 text-white">
                                <tr>
                                    <th class="p-2">Aspek</th>
                                    <th class="p-2 text-center">Predikat</th>
                                    <th class="p-2">Deskripsi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                $aspeks = ['Kelakuan','Kerajinan','Kerapian'];
                                $nilaiMadins = $nilaiKepribadian[$s->id] ?? collect();
                                @endphp
                                @foreach($aspeks as $index => $aspek)
                                @php $data = $nilaiMadins->firstWhere('aspek', $aspek); @endphp
                                <tr class="border-t border-gray-300 dark:border-gray-700">
                                    <td class="p-2">{{ $aspek }}</td>
                                    <td class="p-2 text-center">
                                        <select name="kepribadian[{{ $s->id }}][{{ $index }}][predikat]"
                                            class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 dark:text-gray-200 rounded-lg px-2 py-1 text-center w-20 predikat-select"
                                            data-target="deskripsi-{{ $s->id }}-{{ $index }}">
                                            <option value="">-</option>
                                            @foreach(['A','B','C','D'] as $opt)
                                            <option value="{{ $opt }}" @selected($data?->predikat === $opt)>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2">
                                        <textarea
                                            id="deskripsi-{{ $s->id }}-{{ $index }}"
                                            name="kepribadian[{{ $s->id }}][{{ $index }}][deskripsi]"
                                            rows="2"
                                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-lg px-2 py-1">{{ $data?->deskripsi ?? '' }}</textarea>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    {{-- KO-KURIKULER --}}
                    @if(in_array($jenisLembaga, ['sd','smp']))
                    @php $deskripsiKo = $deskripsiKokurikuler[$s->id] ?? null; @endphp
                    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border border-indigo-200 dark:border-gray-700 rounded-xl p-4">
                        <h4 class="font-semibold text-indigo-700 dark:text-indigo-300 mb-3 flex items-center gap-2">
                            <ion-icon name="sparkles-outline"></ion-icon> Ko-Kurikuler
                        </h4>

                        <textarea
                            name="deskripsi_kokurikuler[{{ $s->id }}]"
                            rows="3"
                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-lg p-2"
                        >{{ $deskripsiKo?->deskripsi }}</textarea>
                    </div>
                    @endif

                    {{-- ABSENSI --}}
                    @php $absensi = $absensiSiswa[$s->id] ?? null; @endphp
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-900 border border-indigo-200 dark:border-gray-700 rounded-xl p-4">
                        <h4 class="font-semibold text-indigo-700 dark:text-indigo-300 mb-3 flex items-center gap-2">
                            <ion-icon name="calendar-outline"></ion-icon> Absensi
                        </h4>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @php
                            $absensiItems = [
                                ['label'=>'Sakit','icon'=>'medkit-outline','color'=>'text-red-500','name'=>'sakit'],
                                ['label'=>'Izin','icon'=>'document-text-outline','color'=>'text-yellow-500','name'=>'izin'],
                                ['label'=>'Alpha','icon'=>'close-circle-outline','color'=>'text-rose-500','name'=>'alpha'],
                                ['label'=>'Hadir','icon'=>'checkmark-done-circle-outline','color'=>'text-green-500','name'=>'hadir'],
                            ];
                            @endphp

                            @foreach($absensiItems as $item)
                            <div class="flex flex-col items-center bg-white dark:bg-gray-800 rounded-lg p-3 border border-gray-200 dark:border-gray-600">
                                <ion-icon name="{{ $item['icon'] }}" class="{{ $item['color'] }} text-xl mb-1"></ion-icon>
                                <label class="text-xs">{{ $item['label'] }}</label>
                                <input type="number" min="0"
                                    name="absensi[{{ $s->id }}][{{ $item['name'] }}]"
                                    value="{{ $absensi?->{$item['name']} ?? 0 }}"
                                    class="text-center w-14 sm:w-16 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-md mt-1">
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- CATATAN WALI --}}
                    <div>
                        <label class="text-sm font-semibold text-indigo-700 dark:text-indigo-300 mb-1 block">Catatan</label>
                        <textarea name="catatan[{{ $s->id }}]" rows="2"
                            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 rounded-lg p-2"
                        >{{ $catatanWali[$s->id]->catatan ?? '' }}</textarea>
                    </div>

                    <!-- Tombol Cetak -->
                    <div class="text-center space-x-2 space-y-2">
                        <a href="{{ route('guru.rapor.cetak', $s->id) }}" target="_blank"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-lg shadow">
                            <ion-icon name="print-outline"></ion-icon> Cetak Rapor
                        </a>

                        <a href="{{ route('guru.rapor.identitas', $s->id) }}" target="_blank"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-4 py-2 rounded-lg shadow">
                            <ion-icon name="id-card-outline"></ion-icon> Identitas
                        </a>

                        <a href="{{ route('guru.rapor.cover', $s->id) }}" target="_blank"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white px-4 py-2 rounded-lg shadow">
                            <ion-icon name="book-outline"></ion-icon> Cover
                        </a>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2 rounded-lg shadow-md">
                <ion-icon name="save-outline"></ion-icon> Simpan Semua
            </button>
        </div>

    </form>
    @endif
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".predikat-select").forEach(select => {
        select.addEventListener("change", function() {
            const p = this.value;
            const targetId = this.dataset.target;
            const t = document.getElementById(targetId);
            if (!t) return;
            t.value = p === "A" ? "Sangat baik." :
                      p === "B" ? "Baik." :
                      p === "C" ? "Cukup baik." :
                      p === "D" ? "Perlu bimbingan." : "";
        });
    });
});
</script>
@endsection
