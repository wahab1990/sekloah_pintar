@extends('member.layouts.app')

@section('content')
<div class="max-w-xl space-y-6">

    <h1 class="text-lg font-semibold text-white">
        ➕ Buat Tiket Support
    </h1>

    <form method="POST" action="{{ route('member.support.store') }}"
          class="space-y-4 bg-slate-900/80 p-6 rounded-2xl border border-white/5">
        @csrf

        {{-- SUBJEK --}}
        <div>
            <label class="text-xs text-slate-400">Subjek</label>
            <input type="text" name="subjek" required
                class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-950 border border-white/10 text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- PRIORITAS --}}
        <div>
            <label class="text-xs text-slate-400">Prioritas</label>
            <select name="prioritas"
                class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-950 border border-white/10 text-white text-sm">
                <option value="normal">Normal</option>
                <option value="rendah">Rendah</option>
                <option value="tinggi">Tinggi</option>
                <option value="urgent">Urgent</option>
            </select>
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="text-xs text-slate-400">Deskripsi Masalah</label>
            <textarea name="deskripsi" rows="4" required
                class="w-full mt-1 px-4 py-2 rounded-lg bg-slate-950 border border-white/10 text-white text-sm resize-none"></textarea>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('member.support.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-700 text-sm text-white">
                Batal
            </a>
            <button
                class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-sm text-white">
                Kirim Tiket
            </button>
        </div>
    </form>

</div>
@endsection
