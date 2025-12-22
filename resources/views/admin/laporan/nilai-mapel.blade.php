@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md p-6 rounded-lg">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">📊 Laporan Nilai Mapel</h2>

    <form method="POST" action="{{ route('admin.laporan.nilai.tampil') }}" target="_blank" class="space-y-4">
        @csrf
        <div>
            <label class="block font-semibold mb-1">Pilih Lembaga</label>
            <select name="lembaga_id" class="w-full border p-2 rounded">
                <option value="">-- Pilih Lembaga --</option>
                @foreach($lembagas as $l)
                    <option value="{{ $l->id }}">{{ $l->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Tahun Ajaran</label>
            <select name="tahun_ajaran_id" class="w-full border p-2 rounded">
                <option value="">-- Pilih Tahun Ajaran --</option>
                @foreach($tahunAjarans as $t)
                    <option value="{{ $t->id }}">{{ $t->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 mt-4">
            <button formaction="{{ route('admin.laporan.nilai.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded">📄 Cetak PDF</button>
            <button formaction="{{ route('admin.laporan.nilai.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded">📊 Export Excel</button>
        </div>
    </form>
</div>
@endsection
