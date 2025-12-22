@php
$fiturs = \App\Models\FrontpageFitur::where('aktif', true)
    ->orderBy('urutan')
    ->get();
@endphp

<section id="fitur" class="py-24 bg-gray-100 dark:bg-gray-800 px-6">
    <h2 class="text-3xl font-bold text-center mb-12">Fitur Sistem</h2>

    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        @foreach($fiturs as $f)
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 text-center shadow-lg hover:-translate-y-2 transition">
            <ion-icon name="{{ $f->ikon }}" class="text-5xl mb-4" style="color:var(--theme)"></ion-icon>
            <h3 class="font-bold text-lg">{{ $f->judul }}</h3>
        </div>
        @endforeach
    </div>
</section>
