@if($fp?->show_testimoni_section && $testis->count() > 0)
<section id="testimoni" class="py-24 px-6 bg-gray-100 dark:bg-gray-800">

    <h2 class="text-3xl font-bold text-center mb-12" style="color: var(--theme)">
        Apa Kata Mereka?
    </h2>

    <div class="max-w-5xl mx-auto">

        <div class="swiper testiSwiper">
            <div class="swiper-wrapper">

                @foreach($testis as $t)
                <div class="swiper-slide">
                    <div class="bg-white dark:bg-gray-700 rounded-2xl p-8 shadow-md text-center 
                                hover:-translate-y-1 transition duration-300">

                        <!-- FOTO PROFIL -->
                        @if($t->photo)
                        <img src="{{ asset('storage/'.$t->photo) }}"
                             class="w-20 h-20 mx-auto rounded-full object-cover mb-4 shadow">
                        @else
                        <div class="w-20 h-20 mx-auto rounded-full bg-gray-300 dark:bg-gray-800 flex items-center justify-center mb-4">
                            <ion-icon name="person-outline" class="text-3xl text-gray-800"></ion-icon>
                        </div>
                        @endif

                        <!-- ISI -->
                        <p class="text-lg italic text-gray-700 dark:text-gray-300 leading-relaxed">
                            “{{ $t->isi }}”
                        </p>

                        <!-- NAMA -->
                        <span class="mt-4 block font-semibold" style="color:var(--theme)">
                            {{ $t->nama }}
                            @if($t->role)
                                <span class="text-gray-500 dark:text-gray-400 font-normal text-sm"> — {{ $t->role }} </span>
                            @endif
                        </span>

                    </div>
                </div>
                @endforeach

            </div>

            <div class="swiper-pagination mt-6"></div>
        </div>
    </div>
</section>
@endif
