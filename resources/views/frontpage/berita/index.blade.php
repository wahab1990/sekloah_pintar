@extends('frontpage.layout')

@section('content')
<section class="py-24 px-6 bg-white dark:bg-gray-900">
    <h2 class="text-3xl font-bold text-center mb-10" style="color:var(--theme)">Berita</h2>

    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
        @foreach($posts as $post)
        <a href="{{ route('berita.show',$post->slug) }}" 
           class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow hover:-translate-y-1 hover:shadow-xl transition overflow-hidden flex flex-col">

            <img src="{{ asset('storage/'.$post->image) }}"
                class="h-48 w-full object-cover">

            <div class="p-5 flex flex-col flex-1">
                <h3 class="font-semibold text-lg mb-2 hover:text-[var(--theme)] transition">
                    {{ $post->title }}
                </h3>
                <p class="text-sm opacity-80 mb-3">
                    {{ Str::limit($post->excerpt, 100) }}
                </p>
                <p class="text-xs opacity-60 mt-auto italic">
                    {{ optional($post->published_at)->format('d M Y') }}
                </p>
            </div>
        </a>
        @endforeach
    </div>

    <div class="text-center mt-12">
        {{ $posts->links() }}
    </div>
</section>
@endsection
