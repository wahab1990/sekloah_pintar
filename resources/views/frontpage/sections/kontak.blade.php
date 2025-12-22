<section id="kontak" class="py-24 px-6 bg-gray-100 dark:bg-gray-800">
    <h2 class="text-3xl font-bold text-center mb-8">Kontak & Lokasi</h2>

    <div class="grid md:grid-cols-2 gap-10 max-w-6xl mx-auto">

    {{-- MAPS --}}
    <div class="rounded-xl overflow-hidden shadow-lg">

        @php
            $mapSrc = null;

            // Jika tabel settings sudah memiliki kolom 'maps'
            if (!empty($setting?->maps)) {
                // Gunakan embed langsung
                $mapSrc = $setting->maps;
            }
            // Jika belum ada maps, fallback ke alamat
            elseif (!empty($setting?->alamat)) {
                $mapSrc = 'https://www.google.com/maps?q=' . urlencode($setting->alamat) . '&output=embed';
            }
        @endphp

        @if($mapSrc)
            <iframe class="w-full h-72" src="{{ $mapSrc }}" loading="lazy"></iframe>
        @else
            <div class="w-full h-72 flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-500">
                Lokasi belum diatur.
            </div>
        @endif
    </div>


    {{-- INFORMASI KONTAK --}}
    <div>
        <p class="mb-4"><strong>Alamat:</strong> {{ $setting->alamat ?? '-' }}</p>
        <p class="mb-4"><strong>Telp:</strong> {{ $setting->telepon ?? '-' }}</p>
        <p class="mb-4"><strong>Email:</strong> {{ $setting->email ?? '-' }}</p>

        @if($waNumberClean)
            <a href="https://wa.me/{{ $setting->telepon ?? '-' }}"
                class="inline-flex gap-2 items-center px-6 py-3 bg-white dark:bg-gray-900 rounded-full shadow font-semibold hover:bg-gray-200 transition">
                <ion-icon name="logo-whatsapp" class="text-2xl"></ion-icon>
                WhatsApp
            </a>
        @endif
    </div>

</div>

</section>
