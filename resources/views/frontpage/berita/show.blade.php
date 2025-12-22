@extends('frontpage.layout')

@section('content')
<section class="py-24 px-6 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto grid md:grid-cols-3 gap-10">

        <!-- KONTEN BERITA -->
        <div class="md:col-span-2">
            <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>

            <p class="text-sm opacity-60 mb-6">
                Dipublikasikan: {{ optional($post->published_at)->format('d M Y') }}
            </p>

            @if($post->image)
            <img src="{{ asset('storage/'.$post->image) }}"
                class="rounded-xl w-full mb-6 shadow">
            @endif

            <div class="prose dark:prose-invert max-w-none leading-relaxed">
                {!! nl2br($post->body) !!}
            </div>
        </div>

        <!-- Berita Lainnya -->
        <aside class="space-y-4">
            <h3 class="font-semibold mb-3 text-lg">Berita Lainnya</h3>

            @foreach($recent as $r)
            <a href="{{ route('berita.show', $r->slug) }}"
                class="block bg-gray-50 dark:bg-gray-800 p-4 rounded-lg shadow hover:text-[var(--theme)] transition">
                {{ $r->title }}
                <p class="text-[10px] opacity-60 mt-1">
                    {{ optional($r->published_at)->format('d M Y') }}
                </p>
            </a>
            @endforeach

        </aside>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('berita.index') }}" 
            class="inline-block px-6 py-3 border border-[var(--theme)] rounded-full hover:bg-[var(--theme)] hover:text-white transition">
            Kembali ke Daftar Berita
        </a>
    </div>
</section>
@endsection
