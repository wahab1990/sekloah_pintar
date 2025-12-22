@extends('frontpage.layout')

@section('title', 'Pengumuman Terbaru')

@section('content')
<section class="py-24 px-6 bg-white dark:bg-gray-900">

    <h2 class="text-3xl font-bold text-center mb-10" style="color:var(--theme)">Pengumuman</h2>

    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8">
        @foreach($pengumuman as $item)
        <a href="{{ route('pengumuman.show', $item->id) }}" 
           class="bg-gray-50 dark:bg-gray-800 rounded-xl shadow hover:-translate-y-1 hover:shadow-xl transition overflow-hidden p-6">

            <h3 class="font-semibold text-lg mb-2 hover:text-[var(--theme)] transition">
                {{ $item->judul }}
            </h3>

            <p class="text-sm opacity-80 mb-3">
                {{ Str::limit(strip_tags($item->isi), 100) }}
            </p>

            <p class="text-xs opacity-60 italic flex items-center gap-1">
                <ion-icon name="calendar-outline"></ion-icon>
                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
            </p>
        </a>
        @endforeach
    </div>

    <div class="text-center mt-12">
        {{ $pengumuman->links() }}
    </div>
</section>
@endsection
