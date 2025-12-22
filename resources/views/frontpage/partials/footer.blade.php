<footer class="bg-gray-950 dark:bg-gray-900 text-gray-400 dark:text-gray-300 pt-12 pb-8 text-center">

    <div class="max-w-7xl mx-auto px-6 space-y-6">

        <!-- LOGO & BRAND -->
        @php
$footerLogo = (!empty($setting?->logo) && Storage::disk('public')->exists($setting->logo))
    ? asset('storage/' . $setting->logo)
    : asset('images/favicon.png');

$footerName = $setting->nama ?? 'Rumah Aplikasi';
@endphp

<div class="flex justify-center items-center gap-3">
    <img src="{{ $footerLogo }}"
         alt="{{ $footerName }}"
         class="h-10 w-10 rounded-full shadow-lg object-cover">
    
    <span class="font-semibold text-lg tracking-wide text-white">
        {{ $footerName }}
    </span>
</div>


        <!-- NAVIGATION -->
        <nav class="flex flex-wrap justify-center gap-5 text-sm font-medium">
            <a href="{{ url('/') }}" class="hover:text-[var(--theme)] transition">Beranda</a>
            <a href="#fitur" class="hover:text-[var(--theme)] transition">Fitur</a>
            <a href="#program" class="hover:text-[var(--theme)] transition">Program</a>
            <a href="#kontak" class="hover:text-[var(--theme)] transition">Kontak</a>
        </nav>

        <!-- SOCIAL ICONS -->
        <div class="flex justify-center gap-5 text-2xl mt-2">
            <a href="https://wa.me/628xxxxxxxxxx"
               target="_blank"
               class="hover:text-[var(--theme)] transition">
               <ion-icon name="logo-whatsapp"></ion-icon>
            </a>
            <a href="mailto:info@rumahaplikasi.id"
               class="hover:text-[var(--theme)] transition">
               <ion-icon name="mail-outline"></ion-icon>
            </a>
            <a href="https://rumahaplikasi.id"
               target="_blank"
               class="hover:text-[var(--theme)] transition">
               <ion-icon name="globe-outline"></ion-icon>
            </a>
        </div>

        <hr class="border-gray-700 dark:border-gray-800 my-6">

        <!-- COPYRIGHT -->
        <p class="text-xs opacity-80">
            © {{ date('Y') }} <a href="https://rumahaplikasi.id" target="_blank" class="text-[var(--theme)] font-semibold hover:underline">Rumah Aplikasi</a><br>
            Solusi Teknologi untuk Pendidikan, Pesantren & Bisnis Digital 🚀
        </p>

    </div>

</footer>
