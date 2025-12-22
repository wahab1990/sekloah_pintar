@extends('frontpage.layout')

@section('content')

<section class="pt-40 pb-20 px-6 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
    <div class="max-w-6xl mx-auto">

        <h1 class="text-3xl md:text-4xl font-extrabold mb-10 text-center" style="color: var(--theme)">
            Berita Terbaru
        </h1>

        @if($posts->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($posts as $post)
            <a href="{{ route('berita.show', $post->slug) }}"
                class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden group hover:-translate-y-2 transition duration-300">

                @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}"
                    class="h-48 w-full object-cover group-hover:brightness-90 transition">
                @else
                <div class="h-48 w-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center">
                    <ion-icon name="image-outline" class="text-4xl opacity-50"></ion-icon>
                </div>
                @endif

                <div class="p-5 flex flex-col h-full">
                    <h2 class="font-bold text-lg leading-tight mb-2 group-hover:text-[var(--theme)] transition">
                        {{ Str::limit($post->title, 80) }}
                    </h2>

                    @if($post->excerpt)
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">
                        {{ Str::limit($post->excerpt, 120) }}
                    </p>
                    @endif

                    <p class="text-xs opacity-70 italic mt-auto">
                        {{ optional($post->published_at)->translatedFormat('d M Y') }}
                    </p>
                </div>
            </a>
            @endforeach

        </div>

        <div class="mt-10">
            {{ $posts->links('pagination::tailwind') }}
        </div>

        @else
        <p class="text-center opacity-70 mt-20">
            Belum ada berita yang dipublikasikan.
        </p>
        @endif

    </div>
</section>

@endsection
