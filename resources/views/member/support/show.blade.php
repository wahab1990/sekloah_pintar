@extends('member.layouts.app')

@section('content')
<div class="flex flex-col h-[80vh] rounded-2xl bg-slate-900/80 border border-white/5">

    {{-- HEADER --}}
    <div class="px-5 py-4 border-b border-white/5">
        <h2 class="text-white text-sm font-semibold">
            {{ $tiket->kode }} — {{ $tiket->subjek }}
        </h2>
        <p class="text-xs text-slate-400">
            Status: {{ strtoupper($tiket->status) }}
        </p>
    </div>

    {{-- CHAT --}}
    <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
        @foreach($tiket->balasan as $msg)
            <div class="flex {{ $msg->pengirim=='admin' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[75%] px-4 py-2 rounded-xl text-sm
                    {{ $msg->pengirim=='admin'
                        ? 'bg-indigo-600 text-white'
                        : 'bg-slate-800 text-slate-200' }}">
                    {!! nl2br(e($msg->pesan)) !!}
                    <div class="text-[10px] text-right opacity-60 mt-1">
                        {{ $msg->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- INPUT --}}
    @if($tiket->status !== 'ditutup')
    <form method="POST" action="{{ route('member.support.reply', $tiket->id) }}"
          class="p-4 border-t border-white/5 flex gap-2">
        @csrf
        <textarea name="pesan" rows="2" required
            class="flex-1 px-4 py-2 rounded-lg bg-slate-950 border border-white/10 text-white text-sm resize-none"
            placeholder="Tulis balasan..."></textarea>

        <button
            class="px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm">
            Kirim
        </button>
    </form>
    @else
        <div class="text-center text-xs text-slate-400 py-4">
            Tiket telah ditutup
        </div>
    @endif

</div>
@endsection
