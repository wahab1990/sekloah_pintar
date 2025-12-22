<x-siswa.layout title="Dashboard Siswa">

    {{-- SECTION: Ringkasan Status Pembayaran --}}
    <section class="bg-white shadow-xl rounded-2xl p-5 mb-6 border border-gray-100 fade-in">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="font-semibold text-gray-800 text-base leading-tight">Status Pembayaran</h2>
                <p class="text-xs text-gray-500 leading-snug">Pantau progres pembayaran SPP & tagihan sekolah Anda.</p>
            </div>
            <ion-icon name="stats-chart-outline" class="text-[var(--warna-tema)] text-5xl"></ion-icon>
        </div>

        <div class="grid grid-cols-3 gap-3 text-center">
            {{-- Lunas --}}
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-3 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="bg-green-100 w-10 h-10 flex items-center justify-center rounded-full mx-auto mb-1.5">
                    <ion-icon name="checkmark-done-outline" class="text-green-600 text-xl"></ion-icon>
                </div>
                <h3 class="font-semibold text-gray-800 text-sm leading-tight">Lunas</h3>
                <p class="text-[11px] text-gray-500 mt-0.5">Tagihan Selesai</p>
            </div>

            {{-- Menunggu --}}
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-3 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="bg-yellow-100 w-10 h-10 flex items-center justify-center rounded-full mx-auto mb-1.5">
                    <ion-icon name="time-outline" class="text-yellow-600 text-xl"></ion-icon>
                </div>
                <h3 class="font-semibold text-gray-800 text-sm leading-tight">Menunggu</h3>
                <p class="text-[11px] text-gray-500 mt-0.5">Konfirmasi TU</p>
            </div>

            {{-- Belum Bayar --}}
            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-3 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="bg-red-100 w-10 h-10 flex items-center justify-center rounded-full mx-auto mb-1.5">
                    <ion-icon name="alert-circle-outline" class="text-red-600 text-xl"></ion-icon>
                </div>
                <h3 class="font-semibold text-gray-800 text-sm leading-tight">Belum Bayar</h3>
                <p class="text-[11px] text-gray-500 mt-0.5">Tagihan Aktif</p>
            </div>
        </div>
    </section>

    {{-- SECTION: Menu Utama --}}
    <section class="grid grid-cols-2 gap-4 fade-in text-center">

        {{-- Tagihan --}}
        <a href="{{ route('siswa.tagihan') }}"
            class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 
              flex flex-col items-center justify-center hover:shadow-xl 
              hover:-translate-y-1 transition-all duration-300 group">
            <div class="bg-[var(--warna-tema)]/10 p-4 rounded-full mb-3 flex items-center justify-center group-hover:bg-[var(--warna-tema)]/20 transition-all">
                <ion-icon name="document-text-outline" class="text-[var(--warna-tema)] text-3xl group-hover:scale-110 transition-transform"></ion-icon>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Daftar Tagihan</h3>
            <p class="text-xs text-gray-500 mt-1 leading-snug">Lihat semua tagihan sekolah</p>
        </a>

        {{-- Pembayaran --}}
        <a href="{{ route('siswa.tagihan') }}"
            class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 
              flex flex-col items-center justify-center hover:shadow-xl 
              hover:-translate-y-1 transition-all duration-300 group">
            <div class="bg-[var(--warna-tema)]/10 p-4 rounded-full mb-3 flex items-center justify-center group-hover:bg-[var(--warna-tema)]/20 transition-all">
                <ion-icon name="cash-outline" class="text-[var(--warna-tema)] text-3xl group-hover:scale-110 transition-transform"></ion-icon>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Pembayaran</h3>
            <p class="text-xs text-gray-500 mt-1 leading-snug">Bayar SPP & tagihan lainnya</p>
        </a>

        {{-- Profil Siswa --}}
        <a href="{{ route('siswa.profil') }}"
            class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 
              flex flex-col items-center justify-center hover:shadow-xl 
              hover:-translate-y-1 transition-all duration-300 group">
            <div class="bg-[var(--warna-tema)]/10 p-4 rounded-full mb-3 flex items-center justify-center group-hover:bg-[var(--warna-tema)]/20 transition-all">
                <ion-icon name="person-outline" class="text-[var(--warna-tema)] text-3xl group-hover:scale-110 transition-transform"></ion-icon>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Profil Saya</h3>
            <p class="text-xs text-gray-500 mt-1 leading-snug">Informasi & biodata lengkap</p>
        </a>

        {{-- Info Sekolah --}}
        <a href="{{ route('siswa.info-sekolah') }}"
            class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 
              flex flex-col items-center justify-center hover:shadow-xl 
              hover:-translate-y-1 transition-all duration-300 group">
            <div class="bg-[var(--warna-tema)]/10 p-4 rounded-full mb-3 flex items-center justify-center group-hover:bg-[var(--warna-tema)]/20 transition-all">
                <ion-icon name="information-circle-outline" class="text-[var(--warna-tema)] text-3xl group-hover:scale-110 transition-transform"></ion-icon>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Info Sekolah</h3>
            <p class="text-xs text-gray-500 mt-1 leading-snug">Pengumuman & jadwal terbaru</p>
        </a>

    </section>



</x-siswa.layout>