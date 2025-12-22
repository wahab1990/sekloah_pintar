@extends('layouts.guru')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">📋 Rekap Absensi Siswa</h2>

    <form action="{{ route('guru.absensi.siswa.simpan') }}" method="POST">
        @csrf

        <table class="min-w-full text-sm border">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Nama Siswa</th>
                    <th class="px-4 py-2 text-center">Sakit</th>
                    <th class="px-4 py-2 text-center">Izin</th>
                    <th class="px-4 py-2 text-center">Alpha</th>
                    <th class="px-4 py-2 text-center">Hadir</th>
                    <th class="px-4 py-2 text-left">Keterangan</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y">
                @foreach($siswas as $s)
                    @php
                        $a = $existing[$s->id] ?? null;
                    @endphp
                    <tr>
                        <td class="px-4 py-2">{{ $s->nama }}</td>
                        <td class="px-2 text-center"><input type="number" min="0" name="absensi[{{ $s->id }}][sakit]" value="{{ $a->sakit ?? 0 }}" class="w-16 border rounded text-center"></td>
                        <td class="px-2 text-center"><input type="number" min="0" name="absensi[{{ $s->id }}][izin]" value="{{ $a->izin ?? 0 }}" class="w-16 border rounded text-center"></td>
                        <td class="px-2 text-center"><input type="number" min="0" name="absensi[{{ $s->id }}][alpha]" value="{{ $a->alpha ?? 0 }}" class="w-16 border rounded text-center"></td>
                        <td class="px-2 text-center"><input type="number" min="0" name="absensi[{{ $s->id }}][hadir]" value="{{ $a->hadir ?? 0 }}" class="w-16 border rounded text-center"></td>
                        <td class="px-2"><input type="text" name="absensi[{{ $s->id }}][keterangan]" value="{{ $a->keterangan ?? '' }}" class="w-full border rounded px-2 py-1"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 text-right">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg shadow">
                💾 Simpan Rekap Absensi
            </button>
        </div>
    </form>
</div>
@endsection
