<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <title>{{ company()->nama_brand ?? company()->nama_perusahaan }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO --}}
    <meta name="description" content="{{ company()->slogan }}">
    <meta name="theme-color" content="{{ company()->warna_utama ?? '#2563eb' }}">

    @php
    $logo = company()->logo && file_exists(public_path('storage/'.company()->logo))
    ? asset('storage/'.company()->logo)
    : asset('images/logo-default.png');

    $favicon = company()->favicon && file_exists(public_path('storage/'.company()->favicon))
    ? asset('storage/'.company()->favicon)
    : $logo;

    $brand = company()->warna_utama ?? '#2563eb';
    $secondary = company()->warna_sekunder ?? '#22c55e';
    @endphp

    {{-- FAVICON --}}
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">
<link rel="manifest" href="/manifest.json">
    {{-- DARK MODE INIT (NO FLASH) --}}
    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            if (
                theme === 'dark' ||
                (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)
            ) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    {{-- TAILWIND CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: '{{ $brand }}',
                        secondary: '{{ $secondary }}',
                    }
                }
            }
        }
    </script>

    {{-- IONICONS --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- ALPINE --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen overflow-x-hidden
             bg-gray-50 text-gray-800
             dark:bg-slate-950 dark:text-slate-100
             transition-colors duration-300">

    {{-- ================= NAVBAR ================= --}}
    <header class="sticky top-0 z-50 backdrop-blur
               bg-white/80 dark:bg-slate-950/70
               border-b border-gray-200 dark:border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            {{-- BRAND --}}
            <a href="/" class="flex items-center gap-3">
                <img src="{{ $logo }}"
                    class="h-12 w-12 rounded-xl object-contain
                        bg-gray-200 dark:bg-white/10 p-1"
                    alt="{{ company()->nama_brand ?? company()->nama_perusahaan }}">
                <div class="leading-tight">
                    <div class="font-bold text-lg">
                        {{ company()->nama_brand ?? company()->nama_perusahaan }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Solusi Digital untuk Bisnis Modern
                    </div>
                </div>
            </a>

            {{-- MENU (DESKTOP) --}}
            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="/" class="hover:text-brand transition">Beranda</a>
                <a href="#layanan" class="hover:text-brand transition">Layanan</a>
                <a href="#flow" class="hover:text-brand transition">Cara Kerja</a>
                <a href="#produk" class="hover:text-brand transition">Produk</a>
                <a href="#kontak" class="hover:text-brand transition">Kontak</a>
            </nav>

            {{-- ACTION --}}
            <div class="flex items-center gap-1 text-gray-600 dark:text-gray-300">

                {{-- DARK MODE --}}
                <div x-data="darkModeToggle()">
                    <button @click="toggle"
                        class="p-2 
                       hover:text-gray-400 dark:hover:text-gray-400 transition"
                        aria-label="Toggle dark mode">
                        <ion-icon
                            :name="isDark ? 'sunny-outline' : 'moon-outline'"
                            class="text-2xl">
                        </ion-icon>
                    </button>
                </div>


                {{-- WHATSAPP --}}
                <a href="{{ route('member.applications') }}"
                    target="_blank"
                    aria-label="WhatsApp"
                    class="p-2 
              hover:text-gray-400 dark:hover:text-gray-400 transition">
                    <ion-icon name="log-in-outline" class="text-3xl"></ion-icon>

                </a>

            </div>

        </div>


    </header>

    <main class="relative pb-32 md:pb-0">
        @yield('content')
    </main>

    {{-- MOBILE QUICK MENU --}}
    @include('partials.mobile-menu')
    {{-- ================= FOOTER ================= --}}
    <footer class="mt-20 bg-white dark:bg-slate-900
               border-t border-gray-200 dark:border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-12 text-sm">

            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <strong class="text-base">{{ company()->nama_perusahaan }}</strong>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        {{ company()->alamat }}
                        @if(company()->kota), {{ company()->kota }} @endif
                        @if(company()->provinsi), {{ company()->provinsi }} @endif
                        @if(company()->kode_pos), {{ company()->kode_pos }} @endif
                        @if(company()->negara), {{ company()->negara }} @endif
                    </p>
                </div>

                <div class="text-gray-600 dark:text-gray-400 space-y-1">
                    @if(company()->email)<p>Email: {{ company()->email }}</p>@endif
                    @if(company()->no_wa)<p>WhatsApp: {{ company()->no_wa }}</p>@endif
                    @if(company()->telepon)<p>Telepon: {{ company()->telepon }}</p>@endif
                    @if(company()->website)<p>Website: {{ company()->website }}</p>@endif
                </div>

                <div class="text-gray-600 dark:text-gray-400">
                    <p>{{ company()->footer_text }}</p>
                </div>
            </div>

            <div class="mt-10 text-center text-xs text-gray-500">
                © {{ date('Y') }} {{ company()->nama_perusahaan }}. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- DARK MODE SCRIPT --}}
    <script>
        function darkModeToggle() {
            return {
                isDark: document.documentElement.classList.contains('dark'),
                toggle() {
                    this.isDark = !this.isDark;
                    document.documentElement.classList.toggle('dark', this.isDark);
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                }
            }
        }
    </script>
    <script>
  // Register SW
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/sw.js').catch(console.error);
    });
  }

  // PWA Install UI
  let deferredPrompt = null;

  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    showInstallBar();
  });

  function showInstallBar() {
    const el = document.getElementById('pwa-install');
    if (el) el.classList.remove('hidden');
  }

  async function installPWA() {
    if (!deferredPrompt) return;
    deferredPrompt.prompt();
    await deferredPrompt.userChoice;
    deferredPrompt = null;
    const el = document.getElementById('pwa-install');
    if (el) el.classList.add('hidden');
  }

  window.addEventListener('appinstalled', () => {
    const el = document.getElementById('pwa-install');
    if (el) el.classList.add('hidden');
  });
</script>
</body>

</html>