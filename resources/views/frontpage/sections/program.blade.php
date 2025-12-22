<section id="program" class="py-24 px-6 text-center bg-white dark:bg-gray-900">
    <h2 class="text-3xl font-bold mb-14" style="color:var(--theme)">Program Unggulan</h2>
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-10">
        @foreach($programs as $p)
        <div class="p-8 bg-gray-50 dark:bg-gray-800 rounded-xl shadow hover:-translate-y-1 transition">
            <ion-icon name="{{ $p->icon }}" class="text-5xl mb-4" style="color:var(--theme)"></ion-icon>
            <h3 class="font-semibold text-xl">{{ $p->title }}</h3>
            @if($p->description)
                <p class="text-gray-600 dark:text-gray-300 text-sm mt-2">{{ $p->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
</section>
