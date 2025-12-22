<section id="aplikasi" class="py-24 px-6 text-center">
    <h2 class="text-3xl font-bold mb-4" style="color:var(--theme)">
        Aplikasi Kami
    </h2>
    <p class="opacity-75 max-w-lg mx-auto mb-12">
        Akses layanan pesantren lebih mudah melalui aplikasi Android.
    </p>

    <!-- Device Showcase Slider -->
    <div class="swiper appSwiper relative max-w-xl mx-auto">
        <div class="swiper-wrapper">

            @foreach(['mobile.png', 'mobile2.png', 'mobile1.png'] as $img)
            <div class="swiper-slide">
                <div class="relative">
                    <!-- Glow Background -->
                    <div class="absolute inset-0 blur-2xl opacity-40
                                rounded-3xl scale-110 animate-pulse"></div>

                    <!-- Phone Mockup Frame -->
                    <div class="relative rounded-3xl p-3 bg-gray-900/90 dark:bg-gray-800
                                max-w-xs mx-auto  shadow-2xl
                                animate-[float_5s_ease-in-out_infinite]">

                        <!-- Screen Image -->
                        <img src="{{ asset($img) }}"
                            class="h-auto object-cover" loading="lazy">
                    </div>
                </div>
            </div>
            @endforeach
            <style>
                @keyframes float {

                    0%,
                    100% {
                        transform: translateX(0);
                    }

                    50% {
                        transform: translateX(-12px);
                    }
                }
            </style>

        </div>

        <div class="swiper-pagination mt-6"></div>
    </div>

    <!-- CTA Download -->
    <a href="/apk"
        class="inline-flex items-center gap-3 mt-10 px-8 py-3 rounded-full
              bg-[var(--theme)] text-white font-semibold shadow-lg
              hover:brightness-110 hover:-translate-y-1 transition-all
              focus:ring-4 focus:ring-[var(--theme)]/30">
        <ion-icon name="logo-android" class="text-2xl"></ion-icon>
        <span>Download Aplikasi Android</span>
    </a>
</section>