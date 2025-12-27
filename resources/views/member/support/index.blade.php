@extends('member.layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold text-white flex items-center gap-2">
            🎧 Tiket Support
        </h1>

        <a href="{{ route('member.support.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-sm text-white">
            + Buat Tiket
        </a>
    </div>

    {{-- LIST TIKET --}}
    @forelse($tikets as $tiket)
        <a href="{{ route('member.support.show', $tiket->id) }}"
           class="block p-4 rounded-xl bg-slate-900/80 border border-white/5 hover:border-indigo-500/40 transition">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white font-medium text-sm">
                        {{ $tiket->subjek }}
                    </p>
                    <p class="text-xs text-slate-400">
                        {{ $tiket->kode }} • {{ $tiket->created_at->diffForHumans() }}
                    </p>
                </div>

                <span class="text-xs px-3 py-1 rounded-full
                    @if($tiket->status=='open') bg-blue-500/10 text-blue-400
                    @elseif($tiket->status=='proses') bg-yellow-500/10 text-yellow-400
                    @elseif($tiket->status=='selesai') bg-green-500/10 text-green-400
                    @else bg-slate-500/10 text-slate-400 @endif">
                    {{ strtoupper($tiket->status) }}
                </span>
            </div>

        </a>
    @empty
        <div class="text-center py-20 text-slate-400 text-sm">
            Belum ada tiket support
        </div>
    @endforelse

</div>
@endsection
