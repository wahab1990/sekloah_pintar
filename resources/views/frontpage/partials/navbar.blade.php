<!-- NAVBAR -->
<nav class="fixed w-full z-50 top-0 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl shadow-sm transition-all">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO & NAMA -->
        <div class="flex items-center gap-3">
            <img src="{{ $logoPath }}" class="h-9 w-9 rounded-full shadow-lg" alt="Logo">
            <span class="font-bold text-lg tracking-wide" style="color:var(--theme)">
                {{ $nama }}
            </span>
        </div>

        <!-- DESKTOP MENU -->
        <div class="hidden md:flex items-center gap-6 font-medium">

            @php
                $menuSections = [
                    ['beranda', 'Beranda'],
                    ['fitur', 'Fitur'],
                    ['program', 'Program'],
                    ['unit', 'Unit'],
                ];
                if ($fp?->show_app_section) $menuSections[] = ['aplikasi', 'Aplikasi'];
                if ($fp?->show_video_section) $menuSections[] = ['video', 'Video'];
                if ($fp?->show_gallery_section) $menuSections[] = ['galeri', 'Galeri'];
                $menuSections[] = ['berita', 'Berita'];
                if ($fp?->show_testimoni_section) $menuSections[] = ['testimoni', 'Testimoni'];
                $menuSections[] = ['kontak', 'Kontak'];
            @endphp

            @foreach($menuSections as [$section, $label])
                <a href="{{ $section === 'beranda' ? route('frontpage') : route('frontpage', ['section'=>$section]) }}"
                   onclick="return handleMenuClick(event, '{{ $section }}')"
                   class="relative py-1 group nav-link">
                    <span class="text-gray-700 dark:text-gray-200 transition group-hover:text-[var(--theme)]">
                        {{ $label }}
                    </span>
                    <span class="absolute left-0 -bottom-0.5 w-0 h-[2px] bg-[var(--theme)] 
                        group-hover:w-full transition-all duration-300"></span>
                </a>
            @endforeach

            <!-- Toggle Dark Mode -->
            <button id="theme-toggle"
                class="ml-4 text-[var(--theme)] text-2xl p-2 hover:scale-110 transition"
                aria-label="Toggle Dark Mode">
                <ion-icon id="theme-icon-sun" name="sunny-outline" class="hidden text-yellow-400"></ion-icon>
                <ion-icon id="theme-icon-moon" name="moon-outline" class="text-gray-700 dark:text-gray-300"></ion-icon>
            </button>
        </div>

        <!-- MOBILE MENU BUTTON -->
        <button id="menu-toggle"
            class="md:hidden text-3xl p-2 rounded-lg bg-gray-200/70 dark:bg-gray-700/70 hover:bg-gray-300 transition">
            <ion-icon name="menu-outline"></ion-icon>
        </button>
    </div>

    <!-- MOBILE DROPDOWN -->
    <div id="mobile-menu"
        class="hidden flex-col space-y-1 px-6 py-4 md:hidden bg-white dark:bg-gray-900 shadow-lg border-t border-gray-200 dark:border-gray-700">

        @foreach($menuSections as [$section, $label])
            <a href="{{ $section === 'beranda' ? route('frontpage') : route('frontpage', ['section'=>$section]) }}"
                onclick="return handleMenuClick(event, '{{ $section }}')"
                class="block py-3 text-base font-medium hover:text-[var(--theme)] border-b border-gray-200 dark:border-gray-700 transition">
                {{ $label }}
            </a>
        @endforeach

        <button id="theme-toggle-mobile"
            class="flex items-center gap-3 py-3 text-base font-medium hover:text-[var(--theme)] transition">
            <ion-icon id="theme-icon-mobile" class="text-2xl" name="moon-outline"></ion-icon>
            <span id="theme-text-mobile"></span>
        </button>
    </div>
</nav>
