@extends('frontpage.layout')

@section('content')
<section class="pt-40 pb-20 px-6 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <div class="max-w-5xl mx-auto">

        <!-- Thumbnail -->
        @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}"
             class="rounded-xl w-full mb-8 shadow-lg object-cover">
        @else
        <div class="w-full h-64 bg-gray-300 dark:bg-gray-700 rounded-xl flex items-center justify-center mb-8">
            <ion-icon name="image-outline" class="text-4xl opacity-50"></ion-icon>
        </div>
        @endif

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight"
            style="color:var(--theme)">
            {{ $post->title }}
        </h1>

        <!-- Meta Info -->
        <div class="flex flex-wrap gap-3 text-sm opacity-70 mb-8">
            <span class="flex items-center gap-1">
                <ion-icon name="calendar-outline"></ion-icon>
                {{ optional($post->published_at)->translatedFormat('d M Y') }}
            </span>
        </div>

        <!-- Body Content -->
        <article class="prose prose-lg dark:prose-invert prose-img:rounded-xl
                        prose-a:text-[var(--theme)] hover:prose-a:opacity-80
                        max-w-none leading-relaxed">
            {!! $post->body !!}
        </article>

        <!-- Share -->
        <div class="mt-12 flex items-center gap-3">
            <span class="font-semibold">Bagikan:</span>

            <a href="https://wa.me/?text={{ urlencode(url()->current()) }}"
               class="p-1 text-green-500 hover:text-green-300 transition">
                <ion-icon name="logo-whatsapp" class="text-2xl"></ion-icon>
            </a>

            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
               class="p-1 text-blue-600  hover:text-blue-300 transition">
                <ion-icon name="logo-facebook" class="text-2xl"></ion-icon>
            </a>
        </div>

        <!-- Divider -->
        <div class="my-14 h-[2px] bg-gray-200 dark:bg-gray-700 rounded-full"></div>

        <!-- Recommended Posts -->
        @if($recentPosts->count() > 1)
        <h3 class="text-2xl font-bold mb-6" style="color:var(--theme)">Berita Lainnya</h3>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($recentPosts->where('id', '!=', $post->id) as $rp)
            <a href="{{ route('berita.show', $rp->slug) }}"
               class="bg-white dark:bg-gray-800 rounded-lg shadow hover:-translate-y-1 transition group overflow-hidden">

                @if($rp->image)
                <img src="{{ asset('storage/'.$rp->image) }}"
                     class="h-32 w-full object-cover group-hover:brightness-90 transition">
                @endif

                <div class="p-4">
                    <h4 class="font-bold text-lg leading-tight group-hover:text-[var(--theme)] transition">
                        {{ Str::limit($rp->title, 50) }}
                    </h4>

                    <p class="text-xs opacity-70 mt-2">
                        {{ optional($rp->published_at)->translatedFormat('d M Y') }}
                    </p>
                </div>
            </a>
            @endforeach

        </div>
        @endif

    </div>
</section>
@endsection
