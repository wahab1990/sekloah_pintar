<x-siswa.layout title="Info Sekolah">
    @php
        $setting = \App\Models\Setting::first();
    @endphp

    <section class="fade-in">
        {{-- Header Sekolah --}}
        <div class="bg-gradient-to-r from-gray-200 to-gray-200/90 text-gray-700 rounded-3xl p-6 shadow-xl mb-6 text-center">
            <div class="flex flex-col items-center">
                <img src="{{ $setting->logo ? asset('storage/'.$setting->logo) : asset('images/default-school.png') }}"
                    class="w-20 h-20 rounded-full object-cover mb-3 border-4 border-white shadow-md" alt="Logo Sekolah">
                <h1 class="text-xl font-bold tracking-wide">{{ $setting->nama_sekolah ?? 'Nama Sekolah' }}</h1>
                <p class="text-sm opacity-90">{{ $setting->email ?? '-' }}</p>
            </div>
        </div>

        {{-- Info Kontak --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5 mb-6">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <ion-icon name="call-outline" class="text-[var(--warna-tema)] text-lg"></ion-icon>
                Kontak & Alamat
            </h2>

            <div class="space-y-2 text-sm text-gray-700">
                <p class="flex items-center gap-2">
                    <ion-icon name="home-outline"></ion-icon>
                    {{ $setting->alamat ?? 'Alamat belum diatur' }}
                </p>
                <p class="flex items-center gap-2">
                    <ion-icon name="call-outline"></ion-icon>
                    {{ $setting->telepon ?? '-' }}
                </p>
                <p class="flex items-center gap-2">
                    <ion-icon name="mail-outline"></ion-icon>
                    {{ $setting->email ?? '-' }}
                </p>
            </div>
        </div>

        {{-- Info Rekening --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <ion-icon name="card-outline" class="text-[var(--warna-tema)] text-lg"></ion-icon>
                Informasi Rekening
            </h2>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm leading-relaxed shadow-inner text-gray-700">
                <p class="flex items-center gap-2"><b>Bank:</b> {{ $setting->bank ?? '-' }}</p>
                <div class="flex items-center justify-between">
                    <p class="flex items-center gap-2"><b>No. Rekening:</b> {{ $setting->no_rekening ?? '-' }}</p>
                    <button 
                        x-data="{ copied: false }"
                        @click="navigator.clipboard.writeText('{{ $setting->no_rekening ?? '' }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="text-[var(--warna-tema)] text-xs font-semibold hover:underline flex items-center gap-1">
                        <ion-icon name="copy-outline" class="text-base"></ion-icon>
                        <span x-text="copied ? 'Disalin!' : 'Salin'"></span>
                    </button>
                </div>
                <p class="flex items-center gap-2"><b>Atas Nama:</b> {{ $setting->atas_nama ?? '-' }}</p>
                @if($setting->catatan_rekening)
                    <p class="text-center italic text-gray-500 mt-2">{{ $setting->catatan_rekening }}</p>
                @endif
            </div>
        </div>
    </section>
</x-siswa.layout>
