@extends('guru.layout')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    <h2 class="text-2xl font-bold text-indigo-700 flex items-center gap-2 mb-6">
        <ion-icon name="book-outline" class="text-3xl text-indigo-500"></ion-icon>
        Input Nilai Santri (MADIN)
    </h2>

    <form method="POST" action="{{ route('guru.nilai.simpan') }}">
        @csrf
        <div class="mb-4">
            <label class="font-semibold text-gray-700">Mata Pelajaran:</label>
            <select name="mapel_id" class="border border-gray-300 rounded-lg p-2 w-full md:w-80">
                <option value="">-- Pilih Mapel --</option>
                @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto mt-6 border border-gray-200 rounded-xl shadow-sm">
            <table class="min-w-full text-sm bg-white">
                <thead class="bg-gradient-to-r from-green-600 to-emerald-500 text-white">
                    <tr>
                        <th class="p-3 text-center w-10">No</th>
                        <th class="p-3 text-left">Nama Santri</th>
                        <th class="p-3 text-center w-24">Nilai</th>
                        <th class="p-3 text-left">Catatan / Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $i => $s)
                        @php
                            $nilai = \App\Models\NilaiMapel::where('lembaga_id', $lembaga->id)
                                ->where('siswa_id', $s->id)
                                ->where('tahun_ajaran_id', $tahunAjaranAktif)
                                ->first();
                        @endphp
                        <tr class="hover:bg-emerald-50">
                            <td class="p-3 text-center">{{ $i + 1 }}</td>
                            <td class="p-3">{{ $s->nama }}</td>
                            <td class="p-2 text-center">
                                <input type="number" name="nilai[{{ $s->id }}][nilai]"
                                    value="{{ $nilai->nilai ?? '' }}"
                                    class="border border-gray-300 rounded-lg w-20 text-center py-1.5 focus:ring-2 focus:ring-green-400">
                            </td>
                            <td class="p-2">
                                <input type="text" name="nilai[{{ $s->id }}][deskripsi]"
                                    value="{{ $nilai->deskripsi ?? '' }}"
                                    class="border border-gray-300 rounded-lg w-full py-1.5 px-2 focus:ring-2 focus:ring-green-400"
                                    placeholder="Catatan atau deskripsi nilai...">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" 
                class="flex items-center gap-2 bg-gradient-to-r from-green-600 to-emerald-500 text-white px-6 py-2.5 rounded-lg shadow-md hover:shadow-lg transition-all">
                <ion-icon name="save-outline"></ion-icon> Simpan Nilai
            </button>
        </div>
    </form>
</div>
@endsection
