<section id="galeri" class="py-24 px-6 bg-gray-100 dark:bg-gray-800">
    <h2 class="text-3xl font-bold text-center mb-12">Galeri Kegiatan</h2>

    <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
        @foreach($galleries as $g)
        <img src="{{ asset('storage/'.$g->image) }}"
            alt="{{ $g->title }}"
            class="rounded-xl shadow-lg hover:scale-105 transition">
        @endforeach
    </div>
</section>
