@extends('frontpage.layout')

@section('content')
<section class="py-20 px-6 bg-white dark:bg-gray-900">

    <div class="max-w-4xl mx-auto">

        {{-- Button Kembali --}}
        <a href="{{ route('pengumuman.index') }}" 
            class="text-[var(--theme)] text-sm flex items-center gap-1 mb-6 hover:underline">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Kembali
        </a>

        @php
            $post = $post ?? $pengumuman; 
        @endphp

        {{-- Judul --}}
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-4">
            {{ $post->judul }}
        </h1>

        {{-- Tanggal --}}
        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 gap-2 mb-5">
            <ion-icon name="calendar-outline"></ion-icon>
            {{ \Carbon\Carbon::parse($post->tanggal_mulai)->translatedFormat('d M Y') }}
            @if($post->tanggal_selesai)
                — {{ \Carbon\Carbon::parse($post->tanggal_selesai)->translatedFormat('d M Y') }}
            @endif
        </div>

        {{-- Garis pemisah --}}
        <div class="border-t border-gray-200 dark:border-gray-700 mb-6"></div>

        {{-- Isi Pengumuman --}}
        <div class="prose dark:prose-invert max-w-none leading-relaxed text-gray-700 dark:text-gray-300">
            {!! nl2br(e($post->isi)) !!}
        </div>

    </div>

</section>
@endsection
