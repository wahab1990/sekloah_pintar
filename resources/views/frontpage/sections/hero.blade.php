<section id="beranda" class="relative w-full h-screen overflow-hidden">

    <!-- Swiper -->
    <div class="swiper heroSwiper w-full h-full">

        <div class="swiper-wrapper">
            @foreach($heroes as $h)
            <div class="swiper-slide relative">

                <!-- Image Layer -->
                <img src="{{ asset('storage/'.$h->image) }}"
                     onerror="this.src='{{ $h->image }}'"
                     loading="lazy"
                     class="hero-image absolute inset-0 w-full h-full object-cover brightness-[.55] scale-110">

                <!-- Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/25 to-black/75"></div>

                <!-- Content -->
                <div class="relative z-20 w-full h-full flex flex-col justify-center items-center px-6 text-center text-white animation-hero">
                    
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight drop-shadow-xl">
                        {!! $h->title ?? ($fp?->hero_title ?? $nama) !!}
                    </h1>

                    @if($h->subtitle || $fp?->hero_subtitle)
                    <p class="mt-4 text-lg md:text-2xl opacity-90 max-w-3xl mx-auto drop-shadow-lg">
                        {!! $h->subtitle ?? $fp->hero_subtitle !!}
                    </p>
                    @endif

                    <!-- CTA Buttons -->
                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <!-- <a href="{{ $fp->ppdb_button_url ?? '/ppdb' }}"
                            class="px-8 py-3 font-bold rounded-full bg-[var(--theme)]
                                   text-white shadow-lg hover:scale-105 transition">
                            {{ $fp->ppdb_button_text ?? 'Daftar PPDB' }}
                        </a> -->

                        <a href="{{ $fp->login_button_url ?? '/login' }}"
                            class="px-8 py-3 rounded-full font-semibold
                                   bg-white/10 hover:bg-white hover:text-gray-900
                                   backdrop-blur-md border border-white/50
                                   shadow-lg transition">
                            {{ $fp->login_button_text ?? 'Masuk Admin' }}
                        </a>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination Bullets -->
        <div class="swiper-pagination"></div>

    </div>

    <!-- Navbar Spacer -->
    <div class="absolute top-0 inset-x-0 h-24 bg-transparent"></div>

</section>

<style>
   .heroSwiper .swiper-slide-active .title {
    opacity: 1;
    transform: translateY(0);
    transition: all 1.3s ease-out;
}

.heroSwiper .title {
    opacity: 0;
    transform: translateY(20px);
}

    /* Ken Burns Zoom Effect */
    @keyframes kenburns {
        from { transform: scale(1); }
        to   { transform: scale(1.12); }
    }
    .hero-image {
        animation: kenburns 9s ease-in-out infinite alternate;
        transition: transform 8s linear;
    }

    /* Fade-up text animation */
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(35px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animation-hero {
        animation: fadeUp 1.1s ease-out;
    }
</style>
