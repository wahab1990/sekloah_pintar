@extends('guru.layout')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    <h2 class="text-2xl font-bold text-indigo-700 flex items-center gap-2 mb-6">
        <ion-icon name="sparkles-outline" class="text-3xl text-indigo-500"></ion-icon>
        Penilaian Ko-Kurikuler
    </h2>

    <form method="POST" action="{{ route('guru.nilai.kokurikuler.store') }}">
        @csrf
        <div class="overflow-x-auto border border-gray-200 rounded-xl shadow-sm">
            <table class="min-w-full text-sm bg-white">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                    <tr>
                        <th class="p-3 text-center w-8">No</th>
                        <th class="p-3 text-left">Nama Siswa</th>
                        @foreach($aspeks as $aspek)
                            <th class="p-3 text-center">{{ $aspek->nama_aspek }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $i => $s)
                        <tr class="hover:bg-indigo-50">
                            <td class="p-2 text-center">{{ $i + 1 }}</td>
                            <td class="p-2">{{ $s->nama }}</td>
                            @foreach($aspeks as $aspek)
                                <td class="p-2 text-center">
                                    <input type="number" name="nilai[{{ $s->id }}][{{ $aspek->id }}][nilai]"
                                           class="border border-gray-300 rounded w-16 text-center focus:ring-2 focus:ring-indigo-400"
                                           min="0" max="100">
                                    <input type="text" name="nilai[{{ $s->id }}][{{ $aspek->id }}][deskripsi]"
                                           class="mt-1 w-full border border-gray-300 rounded text-xs px-2 py-1"
                                           placeholder="Deskripsi singkat">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" 
                class="flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-lg shadow-md hover:shadow-lg transition-all">
                <ion-icon name="save-outline" class="text-lg"></ion-icon> Simpan Nilai
            </button>
        </div>
    </form>
</div>
@endsection
