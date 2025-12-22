@extends('frontpage.layout')

@section('content')
<section class="py-24 px-6 bg-white dark:bg-gray-900">

    <h2 class="text-3xl font-bold text-center mb-10" style="color:var(--theme)">
        Pengumuman
    </h2>

    @if($pengumuman->count())
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach($pengumuman as $item)
        <a href="{{ route('pengumuman.show', $item->id) }}" 
           class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow hover:-translate-y-1 hover:shadow-xl transition overflow-hidden p-6 flex flex-col">

            {{-- Judul --}}
            <h3 class="font-semibold text-lg mb-2 hover:text-[var(--theme)] transition">
                {{ $item->judul }}
            </h3>

            {{-- Isi singkat --}}
            <p class="text-sm text-gray-600 dark:text-gray-300 opacity-90 mb-3">
                {{ Str::limit(strip_tags($item->isi), 110) }}
            </p>

            {{-- Tanggal --}}
            <p class="text-xs text-gray-500 dark:text-gray-400 italic mt-auto flex items-center gap-1">
                <ion-icon name="calendar-outline" class="text-base"></ion-icon>
                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
            </p>

        </a>
        @endforeach

    </div>

    {{-- Pagination --}}
    <div class="text-center mt-12">
        {{ $pengumuman->onEachSide(1)->links() }}
    </div>

    @else
    <p class="text-center text-gray-500 py-20 dark:text-gray-300">
        Belum ada pengumuman saat ini
    </p>
    @endif

</section>
@endsection
