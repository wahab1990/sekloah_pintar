<section id="pengumuman" class="py-24 px-6 bg-white dark:bg-gray-900">
    <h2 class="text-3xl font-bold text-center mb-12" style="color: var(--theme)">
        Pengumuman
    </h2>

    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6">
        @foreach($announcements as $a)
        <div class="group bg-gray-50 dark:bg-gray-800 p-6 rounded-2xl shadow-md 
                    hover:-translate-y-1 hover:shadow-xl transition-all duration-300
                    border border-transparent hover:border-[var(--theme)]">

            <h3 class="font-semibold text-lg leading-snug 
                       text-gray-900 dark:text-gray-100 group-hover:text-[var(--theme)] transition">
                {{ $a->judul }}
            </h3>

            <p class="mt-3 text-sm opacity-75 leading-relaxed">
                {{ Str::limit(strip_tags($a->isi), 100) }}
            </p>

            <div class="mt-4 flex justify-between items-center text-xs opacity-75">
                <span class="italic">
                    {{ \Carbon\Carbon::parse($a->tanggal_mulai)->format('d M Y') }}
                    @if($a->tanggal_selesai)
                    – {{ \Carbon\Carbon::parse($a->tanggal_selesai)->format('d M Y') }}
                    @endif
                </span>

                <span class="px-2 py-1 rounded-md text-white text-[10px] font-semibold bg-[var(--theme)]">
                    {{ $a->kategori ?? 'Umum' }}
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('pengumuman.index') }}"
            class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[var(--theme)]
          text-[var(--theme)] hover:bg-[var(--theme)] hover:text-white transition font-medium">
            Lihat Semua Pengumuman
            <ion-icon name="chevron-forward-outline"></ion-icon>
        </a>

    </div>
</section>