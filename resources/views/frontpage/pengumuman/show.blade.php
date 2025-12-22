@extends('frontpage.layout')

@php
    $seoTitle = $post->judul . ' - Pengumuman';
    $seoDescription = \Illuminate\Support\Str::limit(strip_tags($post->isi), 150);
@endphp

@section('content')

<section class="max-w-4xl mx-auto px-4 md:px-6 py-12 font-sans">

    <!-- Back Button -->
    <a href="{{ route('pengumuman.index') }}"
        class="text-[var(--theme)] hover:underline flex gap-2 items-center text-sm mb-6">
        <ion-icon name="arrow-back-outline" class="text-base"></ion-icon>
        Kembali ke Pengumuman
    </a>

    <!-- Judul -->
    <h1 class="text-3xl font-extrabold text-gray-800 mb-3 leading-snug">
        {{ $post->judul }}
    </h1>

    <!-- Meta Info -->
    <div class="flex flex-wrap gap-4 items-center text-xs text-gray-500 mb-6">

        <span class="flex items-center gap-1">
            <ion-icon name="calendar-outline" class="text-base"></ion-icon>
            {{ \Carbon\Carbon::parse($post->tanggal_mulai)->translatedFormat('d M Y') }}
        </span>

        @if($post->tanggal_selesai)
        <span class="flex items-center gap-1">
            — {{ \Carbon\Carbon::parse($post->tanggal_selesai)->translatedFormat('d M Y') }}
        </span>
        @endif

        @if($post->kategori)
        <span class="px-3 py-1 rounded-full bg-[var(--theme)] text-white uppercase text-[10px]">
            {{ $post->kategori }}
        </span>
        @endif
    </div>

    <div class="border-t border-gray-200 mb-6"></div>

    <div class="text-gray-700 leading-relaxed text-[15px] mb-10">
        {!! nl2br(e($post->isi)) !!}
    </div>

    <div class="flex items-center gap-3">
        <span class="text-xs font-medium text-gray-500">Bagikan :</span>

        <a href="https://wa.me/?text={{ urlencode($post->judul . ' - ' . url()->current()) }}"
           target="_blank"
           class="px-4 py-2 text-xs rounded-full bg-green-500 text-white flex items-center gap-2 hover:bg-green-600">
            <ion-icon name="logo-whatsapp"></ion-icon> WhatsApp
        </a>
    </div>

</section>

@endsection
