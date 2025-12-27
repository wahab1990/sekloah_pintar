@php
use Illuminate\Support\Facades\DB;

$brand = DB::table('company_settings')->first();

$brandName = $brand->nama_brand
?? ($brand->nama_perusahaan ?? 'AutoPilot');

// LOGO & FAVICON
$logo = (!empty($brand->logo) && file_exists(public_path('storage/'.$brand->logo)))
? asset('storage/'.$brand->logo)
: asset('images/logo-default.png');

$favicon = (!empty($brand->favicon) && file_exists(public_path('storage/'.$brand->favicon)))
? asset('storage/'.$brand->favicon)
: $logo;

$themeColor = $brand->warna_utama ?? '#2563eb';
@endphp
<!doctype html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $brandName }} · Member</title>

    {{-- THEME / PWA --}}
    <meta name="theme-color" content="{{ $themeColor }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    {{-- FAVICON --}}
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">

    {{-- ================= DARK MODE INIT (NO FLASH) ================= --}}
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
                        primary: '{{ $themeColor }}',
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

    {{-- SERVICE WORKER --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</head>

<body
    class="h-full
           bg-slate-50 text-slate-900
           dark:bg-slate-950 dark:text-slate-100
           transition-colors duration-300">

    <div class="min-h-full flex flex-col">

        {{-- ================= TOPBAR ================= --}}
        <header
            class="sticky top-0 z-40 backdrop-blur
               bg-white/80 dark:bg-slate-950/70
               border-b border-slate-200 dark:border-white/10">

            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

                {{-- BRAND --}}
                <div class="flex items-center gap-3">
                    <img src="{{ $logo }}"
                        alt="{{ $brandName }}"
                        class="w-10 h-10 rounded-2xl object-contain
                            bg-slate-200 dark:bg-white/10 p-1">
                    <div class="leading-tight">
                        <div class="font-semibold">{{ $brandName }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Member Area
                        </div>
                    </div>
                </div>
                @php
                $menungguCount = menungguCount();
                $cartCount = cartCount();
                @endphp

                <nav class="hidden md:flex items-center gap-2">

                    {{-- HOME --}}
                    <a href="{{ route('member.dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition
       {{ request()->routeIs('member.dashboard')
            ? 'bg-slate-200 dark:bg-white/10 font-semibold'
            : 'hover:bg-slate-100 dark:hover:bg-white/5' }}">
                        <ion-icon name="home-outline"></ion-icon>
                        Home
                    </a>

                    {{-- BELANJA --}}
                    <a href="{{ route('member.products') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition
       {{ request()->routeIs('member.products*')
            ? 'bg-slate-200 dark:bg-white/10 font-semibold'
            : 'hover:bg-slate-100 dark:hover:bg-white/5' }}">
                        <ion-icon name="apps-outline"></ion-icon>
                        Belanja
                    </a>

                    {{-- PESANAN --}}
                    <a href="{{ route('member.orders') }}"
                        class="relative flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition
       {{ request()->routeIs('member.orders*')
            ? 'bg-slate-200 dark:bg-white/10 font-semibold'
            : 'hover:bg-slate-100 dark:hover:bg-white/5' }}">
                        <ion-icon name="receipt-outline"></ion-icon>
                        Pesanan

                        @if($menungguCount > 0)
                        <span class="absolute -top-1 -right-1
                         min-w-[18px] h-[18px]
                         text-[10px] font-bold
                         bg-rose-600 text-white
                         rounded-full
                         flex items-center justify-center
                         ring-2 ring-white dark:ring-slate-900">
                            {{ $menungguCount }}
                        </span>
                        @endif
                    </a>

                    {{-- KERANJANG --}}
                    <a href="{{ route('member.cart') }}"
                        class="relative flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition
              hover:bg-slate-100 dark:hover:bg-white/5">
                        <ion-icon name="cart-outline"></ion-icon>
                        Keranjang

                        @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1
                         min-w-[18px] h-[18px]
                         text-[10px] font-bold
                         bg-indigo-600 text-white
                         rounded-full
                         flex items-center justify-center
                         ring-2 ring-white dark:ring-slate-900">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>
                    <a href="{{ route('member.profile') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm transition
       {{ request()->routeIs('member.profile*')
            ? 'bg-slate-200 dark:bg-white/10 font-semibold'
            : 'hover:bg-slate-100 dark:hover:bg-white/5' }}">
                        <ion-icon name="person-outline"></ion-icon>
                        Profile
                    </a>
                    {{-- DARK MODE --}}
                    <div x-data="darkModeToggle()" class="ml-2">
                        <button @click="toggle"
                            class="flex items-center justify-center
           w-10 h-10
           rounded-xl border
           border-slate-300 dark:border-white/10
           bg-white dark:bg-white/5
           hover:bg-slate-100 dark:hover:bg-white/10
           transition">
                            <ion-icon
                                :name="isDark ? 'sunny-outline' : 'moon-outline'"
                                class="text-lg">
                            </ion-icon>
                        </button>

                    </div>
                </nav>


                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('member.logout') }}">
                    @csrf
                    <button
                        class="flex items-center gap-1 text-xs px-3 py-2 rounded-xl
                           border border-slate-300 dark:border-white/10
                           bg-white dark:bg-white/5
                           hover:bg-slate-100 dark:hover:bg-white/10">
                        <ion-icon name="log-out-outline"></ion-icon>
                        Logout
                    </button>
                </form>

            </div>
        </header>

        {{-- ================= MAIN ================= --}}
        <main class="py-6 pb-28 sm:pb-6">
            <div class="max-w-6xl mx-auto px-4">
                @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-500/30
                        bg-emerald-500/10 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 rounded-2xl border border-rose-500/30
                        bg-rose-500/10 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
                @endif

                <x-pwa-install-banner />

                @yield('content')
            </div>
        </main>

        {{-- ================= MOBILE BOTTOM NAV ================= --}}
        <nav class="fixed bottom-0 inset-x-0 z-50 md:hidden">
            <div class="relative max-w-6xl mx-auto px-2 pb-1">

                {{-- CONTAINER BAR (RELATIVE) --}}
                <div
                    class="relative rounded-3xl
                   bg-white/90 dark:bg-slate-950/85
                   backdrop-blur
                   border border-slate-200 dark:border-white/10
                   shadow-2xl shadow-black/30
                   px-2 pt-2 pb-2">

                    {{-- GRID MENU --}}
                    <div class="grid grid-cols-5 text-center text-[11px]">

                        <a href="{{ route('member.dashboard') }}"
                            class="flex flex-col items-center gap-1 py-2">
                            <ion-icon name="home-outline" class="text-xl"></ion-icon>
                            <span>Home</span>
                        </a>

                        <a href="{{ route('member.products') }}"
                            class="flex flex-col items-center gap-1 py-2">
                            <ion-icon name="cart-outline" class="text-xl"></ion-icon>
                            <span>Order</span>
                        </a>

                        {{-- SLOT TENGAH (KOSONG, UNTUK JARAK) --}}
                        <div></div>

                        @php
                        $menungguCount = function_exists('menungguCount')
                        ? menungguCount()
                        : 0;
                        @endphp

                        <a href="{{ route('member.orders') }}"
                            class="relative flex flex-col items-center gap-1 py-2">

                            {{-- ICON --}}
                            <ion-icon name="receipt-outline" class="text-xl"></ion-icon>

                            {{-- BADGE --}}
                            @if($menungguCount > 0)
                            <span
                                class="absolute -top-1 right-2
                   min-w-[18px] h-[18px]
                   px-1 text-[10px]
                   bg-red-600 text-white
                   rounded-full
                   flex items-center justify-center
                   leading-none">
                                {{ $menungguCount }}
                            </span>
                            @endif

                            <span class="text-xs">Pesanan</span>
                        </a>

                        <a href="{{ route('member.profile') }}"
                            class="flex flex-col items-center gap-1 py-2">
                            <ion-icon name="person-outline" class="text-xl"></ion-icon>
                            <span>Profil</span>
                        </a>
                    </div>

                    {{-- DARK MODE (CENTER FLOATING) --}}
                    <div x-data="darkModeToggle()"
                        class="absolute left-1/2 -top-8 -translate-x-1/2">
                        <button @click="toggle"
                            class="flex items-center justify-center
                           w-16 h-16 rounded-full
                           bg-gradient-to-br from-indigo-600 to-purple-600
                           text-white
                           
                           ring-4 ring-white dark:ring-slate-950
                           active:scale-95 transition">
                            <ion-icon
                                :name="isDark ? 'sunny-outline' : 'moon-outline'"
                                class="text-2xl">
                            </ion-icon>
                        </button>
                    </div>

                </div>
            </div>
        </nav>

    </div>
    @include('member.components.floating-cart')

    {{-- ================= DARK MODE SCRIPT ================= --}}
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

</body>

</html>