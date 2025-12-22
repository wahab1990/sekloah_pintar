<section id="berita" class="py-24 px-6 bg-white dark:bg-gray-900">
    <h2 class="text-3xl font-bold text-center mb-10" style="color:var(--theme)">
        Berita Terbaru
    </h2>

    <div class="max-w-7xl mx-auto">
        @if($posts->count())
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                @foreach($posts as $post)
                <a href="{{ route('berita.show', $post->slug) }}" class="swiper-slide">

                    <article class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden 
                                    flex flex-col h-full group transition-transform hover:-translate-y-2">

                        @if($post->image)
                        <img src="{{ asset('storage/'.$post->image) }}"
                            class="h-48 w-full object-cover group-hover:scale-[1.03] transition-all duration-500">
                        @endif

                        <div class="p-5 flex flex-col flex-1 text-left">

                            @if($post->category)
                            <span class="text-xs font-semibold text-white bg-[var(--theme)] px-2 py-1 rounded mb-2 w-fit">
                                {{ $post->category }}
                            </span>
                            @endif

                            <h3 class="font-bold text-lg mb-3 group-hover:text-[var(--theme)] transition">
                                {{ $post->title }}
                            </h3>

                            <p class="text-sm opacity-80 line-clamp-3 mb-4">
                                {{ Str::limit(strip_tags($post->excerpt ?? $post->content), 120) }}
                            </p>

                            <span class="mt-auto text-xs opacity-60 italic">
                                {{ optional($post->published_at)->format('d M Y') }}
                            </span>

                        </div>
                    </article>

                </a>
                @endforeach

            </div>

            <div class="swiper-pagination mt-6"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('berita.index') }}"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[var(--theme)]
                       text-[var(--theme)] hover:bg-[var(--theme)] hover:text-white transition font-medium">
                Lihat Semua Berita
                <ion-icon name="chevron-forward-outline"></ion-icon>
            </a>
        </div>

        @else
            <p class="text-center opacity-70">Belum ada berita yang dipublikasikan.</p>
        @endif
    </div>
</section>
