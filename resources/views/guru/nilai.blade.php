@extends('guru.layout')

@section('content')
<div class="p-6 max-w-6xl mx-auto text-gray-900 dark:text-gray-200 transition-all duration-300
    bg-white/90 dark:bg-[#1e293b] rounded-xl shadow-sm">

    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
        <h2 class="text-2xl font-bold text-indigo-700 flex items-center gap-2">
            <ion-icon name="book-outline" class="text-3xl text-indigo-500"></ion-icon>
            Input Nilai ({{ strtoupper($lembaga->jenis) }})
        </h2>

        <a href="{{ route('guru.dashboard') }}"
            class="text-sm text-indigo-600 hover:underline flex items-center gap-1">
            <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Dashboard
        </a>
    </div>

    <!-- ======================= -->
    <!-- NOTIFIKASI -->
    <!-- ======================= -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 rounded-md mb-4 flex items-center gap-2 animate-fade-in">
        <ion-icon name="checkmark-circle-outline" class="text-green-600"></ion-icon>
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-md mb-4 flex items-center gap-2 animate-fade-in">
        <ion-icon name="alert-circle-outline" class="text-red-600"></ion-icon>
        {{ $errors->first() }}
    </div>
    @endif


    <form method="POST" action="{{ route('guru.nilai.simpan') }}">
        @csrf

       <div class="mb-3">
            <label class="font-semibold">Mata Pelajaran:</label>
            <select name="mapel_id"
                onchange="window.location='?mapel_id='+this.value"
                class="border p-2 w-full rounded">
                <option value="">-- Pilih Mapel --</option>
                @foreach($mapels as $m)
                    <option value="{{ $m->id }}" {{ $m->id == request('mapel_id') ? 'selected' : '' }}>
                        {{ $m->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($selectedMapel)
        <div class="mb-3">
            <label class="font-semibold">Kelas:</label>
            <select name="kelas_id"
                onchange="window.location='?mapel_id={{ $selectedMapel->id }}&kelas_id='+this.value"
                class="border p-2 w-full rounded">
                <option value="">-- Pilih Kelas --</option>

                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif


        @if(!$selectedMapel)
            <div class="alert-yellow">Silakan pilih mapel terlebih dahulu.</div>

        @elseif(!request('kelas_id'))
            <div class="alert-blue">Silakan pilih kelas.</div>

        @elseif($siswas->count() == 0)
            <div class="alert-yellow">Tidak ada siswa pada kelas ini.</div>

        @else

        
        <!-- ======================= -->
        <!-- DAFTAR TP -->
        <!-- ======================= -->
        <div class="flex justify-between mt-10 mb-3">
            <h3 class="text-lg font-semibold text-purple-700 flex items-center gap-2">
                <ion-icon name="layers-outline"></ion-icon>
                Daftar Tujuan Pembelajaran (TP)
            </h3>
        
            <button type="button" onclick="openTpModal()"
                class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded text-xs shadow">
                + Tambah TP
            </button>
        </div>
        
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full text-xs sm:text-sm">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="p-2 text-center w-10">No</th>
                        <th class="p-2 w-32">Kode TP</th>
                        <th class="p-2">Deskripsi TP</th>
                        <th class="p-2 text-center w-16">Aksi</th>
                    </tr>
                </thead>
        
                <tbody>
                    @if($tpList->count() == 0)
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">
                                Belum ada TP. Tambahkan TP terlebih dahulu 👆
                            </td>
                        </tr>
                    @else
                        @foreach($tpList as $t => $tp)
                        <tr class="hover:bg-purple-50">
                            <td class="p-2 text-center">{{ $t + 1 }}</td>
                            <td class="p-2 font-semibold">{{ $tp->kode_tp }}</td>
                            <td class="p-2">{{ $tp->deskripsi_tp }}</td>
                            <td class="p-2 text-center">
                                <button type="button"
                                    onclick="deleteTp({{ $tp->id }})"
                                    class="text-red-500 hover:text-red-700"
                                    title="Hapus TP">
                                    <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        
        <div class="flex justify-between mt-10 mb-3">
            <h3 class="text-lg font-semibold text-purple-700 flex items-center gap-2">
                <ion-icon name="document-text-outline" class="text-indigo-600"></ion-icon>
Daftar Nilai Siswa
            </h3>
           
        </div>
        <div class="overflow-x-auto mt-4 rounded-xl border border-gray-200 shadow-sm">
            
            <table class="min-w-full text-xs sm:text-sm bg-white">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="p-2 text-center w-8">No</th>
                        <th class="p-2 text-left">Nama Siswa</th>
                        <th class="p-2 text-center w-24">Nilai</th>

                        <th class="p-2 text-left">Penilaian Tujuan Pembelajaran</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($siswas as $i => $s)
                    @php
                    $nilaiMapel = \App\Models\NilaiMapel::where([
                    'lembaga_id' => $lembaga->id,
                    'siswa_id' => $s->id,
                    'mapel_id' => $selectedMapel->id,
                    'tahun_ajaran_id' => $tahunAjaranAktif,
                    'semester' => $semesterAktif
                    ])->first();
                    @endphp

                    <tr class="hover:bg-indigo-50">
                        <td class="p-2 text-center">{{ $i+1 }}</td>

                        <td class="p-2 text-gray-700 dark:text-gray-200">
                            <div class="flex items-center gap-2 justify-start ">
                                <ion-icon name="person-circle-outline" class="text-indigo-500 text-2xl"></ion-icon>
                                <span class="relative">{{ $s->nama }}</span>
                            </div>
                        </td>



                        <td class="text-center">
                            <input type="number"
                                name="nilai[{{ $s->id }}][nilai]"
                                value="{{ $nilaiMapel->nilai ?? '' }}"
                                class="nilai border border-gray-300 rounded-lg w-15 text-center py-1.5"
                                min="0" max="100">
                        </td>

                        <!-- PENILAIAN PER TP -->
                        <td class="p-2 align-top">
                            @foreach($tpList as $tp)
                            @php
                            $nilaiTP = $nilaiMapel
                            ? \App\Models\NilaiMapelTP::where([
                            'nilai_mapel_id' => $nilaiMapel->id,
                            'tp_id' => $tp->id
                            ])->first()
                            : null;
                            @endphp

                            <label class="flex items-center gap-2 mb-1">
                                <input type="checkbox"
                                    class="tp-check h-5 w-5 accent-purple-600"
                                    data-deskripsi="{{ $tp->deskripsi_tp }}"
                                    data-siswa="{{ $s->id }}"
                                    name="tp[{{ $tp->id }}][{{ $s->id }}]"
                                    value="1"
                                    @checked($nilaiTP && $nilaiTP->nilai == 1)>
                                <span class="text-gray-700 dark:text-gray-300">{{ $tp->deskripsi_tp }}</span>
                            </label>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



        <!-- ======================= -->
        <!-- BUTTON SIMPAN -->
        <!-- ======================= -->
        <div class="flex justify-end mt-6">
            <button class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2 rounded-lg shadow-md hover:-translate-y-0.5 transition flex items-center gap-2">
                <ion-icon name="save-outline"></ion-icon>
                Simpan Semua Nilai
            </button>
        </div>

        @endif
    </form>
    <!-- Modal Tambah TP -->
    <div id="tpModal"
        class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-96 p-6 rounded-lg shadow-xl">
            <h3 class="text-lg font-semibold mb-3">Tambah Tujuan Pembelajaran</h3>

            <form method="POST" action="{{ route('guru.tp.store') }}">
                @csrf
                <input type="hidden" name="mapel_id" value="{{ request('mapel_id') }}">
                <textarea name="nama_tp" rows="3" required
                    class="border w-full px-2 py-1 mt-1 rounded text-sm"
                    placeholder="Deskripsi TP..."></textarea>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeTpModal()" class="text-gray-600">Batal</button>
                    <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-1.5 rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <form id="formDeleteTp" method="POST" class="hidden">@csrf @method('DELETE')</form>

<div class="mt-8 p-4 rounded-lg shadow-sm transition-all duration-300
    bg-gray-50 border border-gray-200 
    dark:bg-[#0f172a] dark:border-gray-700">

    <h3 class="text-lg font-semibold mb-2 flex items-center gap-2
        text-indigo-700 dark:text-indigo-300">
        <ion-icon name="analytics-outline" class="text-indigo-500 dark:text-indigo-300"></ion-icon>
        Rata-Rata Nilai Kelas
    </h3>

    <p class="text-sm text-gray-700 dark:text-gray-300">
        Nilai rata-rata kelas:
        <span id="rataKelas" class="font-bold text-indigo-700 dark:text-indigo-300 text-lg">0</span>
    </p>

</div>

</div>




<style>
    /* TABEL */
    thead.bg-indigo-600 th {
        background-color: #4f46e5 !important;
    }

    tbody tr:hover {
        background-color: rgba(99,102,241,0.08);
    }

    /* DARK MODE */
    .dark table thead {
        background-color: #4338ca !important;
    }

    .dark table tbody tr:hover {
        background-color: rgba(255,255,255,0.06);
    }

    .dark table,
    .dark table td,
    .dark table th {
        border-color: rgba(255,255,255,0.08) !important;
    }

    .dark select,
    .dark input[type="number"],
    .dark textarea {
        background-color: #0f172a !important;
        border-color: #475569 !important;
        color: #f1f5f9 !important;
    }

    .dark .alert-blue {
        background-color: #1e293b !important;
        border-left: 4px solid #3b82f6;
        color: #e2e8f0;
    }

    .dark .alert-yellow {
        background-color: #3f3d1e !important;
        border-left: 4px solid #fbbf24;
        color: #fff;
    }

    .dark #tpModal div {
        background-color: #1e293b !important; 
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }

    .dark #rataKelas {
        color: #a5b4fc !important;
    }

    .bg-white {
        background-color: white !important;
    }
    .dark .bg-white {
        background-color: #0f172a !important;
    }
</style>

<script>
    function openTpModal() {
        document.getElementById('tpModal').classList.remove('hidden');
    }

    function closeTpModal() {
        document.getElementById('tpModal').classList.add('hidden');
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        /* ========================== */
        /* Logika Predikat & Rata-rata */
        /* ========================== */
        const predikat = v => {
            v = parseInt(v) || 0;
            return v >= 95 ? 'A+' :
                v >= 90 ? 'A' :
                v >= 85 ? 'B+' :
                v >= 80 ? 'B' :
                v >= 75 ? 'C+' :
                v >= 70 ? 'C' :
                v >= 60 ? 'D' : 'E';
        };

        const hitungRata = () => {
            let total = 0,
                count = 0;
            document.querySelectorAll('.nilai').forEach(inp => {
                let v = parseInt(inp.value);
                if (!isNaN(v)) total += v, count++;
            });
            document.getElementById('rataKelas').innerText =
                count ? (total / count).toFixed(2) : 0;
        };

        document.querySelectorAll('.nilai').forEach(inp => {
            inp.addEventListener('input', () => {
                let v = parseInt(inp.value) || 0;
                let row = inp.closest('tr');

                row.querySelector('.predikat').value = predikat(v);
                row.querySelector('.rata').value = v;

                hitungRata();
            });
        });

        hitungRata();


        /* ==============================================
           🔥 Fitur Baru: TP Checkbox & TP Manual realtime
        =============================================== */
        function updateDeskripsi(siswaId) {

            // Ambil semua TP yang dicentang
            let selectedTPs = [...document.querySelectorAll(
                `.tp-check[data-siswa="${siswaId}"]:checked`
            )].map(c => c.dataset.deskripsi);

            // Ambil isi manual jika ada
            let manualInput = document.querySelector(`.tp-manual[data-siswa="${siswaId}"]`);
            if (manualInput && manualInput.value.trim() !== '') {
                selectedTPs.push(manualInput.value.trim());
            }

            // Gabungkan menjadi satu kalimat
            let deskripsiFinal = selectedTPs.join(', ');

            // Set ke kolom deskripsi nilai utama
            let inputDesk = document.querySelector(`.deskripsi[data-siswa="${siswaId}"]`);
            if (inputDesk) inputDesk.value = deskripsiFinal;
        }


        // Aktifkan pemantauan Checkbox TP
        document.querySelectorAll('.tp-check').forEach(cek => {
            cek.addEventListener('change', () => updateDeskripsi(cek.dataset.siswa));
        });

        // Aktifkan pemantauan Input Manual TP
        document.querySelectorAll('.tp-manual').forEach(inp => {
            inp.addEventListener('input', () => updateDeskripsi(inp.dataset.siswa));
        });

    });

    function openTpModal() {
        tpModal.classList.remove('hidden');
        tpModal.classList.add('flex');
    }

    function closeTpModal() {
        tpModal.classList.add('hidden');
        tpModal.classList.remove('flex');
    }

    function deleteTp(id) {
        if (confirm('Hapus TP ini?')) {
            let f = document.getElementById('formDeleteTp');
            f.action = '/guru/tp/' + id;
            f.submit();
        }
    }
</script>


@endsection