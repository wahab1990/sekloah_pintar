<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="theme-color" content="{{ $warna }}">

    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoOgImage }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ $logoPath }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $logoPath }}">
    <link rel="apple-touch-icon" href="{{ $logoPath }}">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    {{-- Swiper CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        :root {
            --theme: {{ $warna }};
        }

        .hero {
            background: linear-gradient(135deg, var(--theme), #1e293b);
            padding-top: 120px;
            /* Tambahkan ini */
        }

        .dark .hero {
            background: linear-gradient(135deg, #0b1b25, var(--theme));
        }

        /* Tambahkan untuk navbar agar benar2 solid */
        .nav-fix {
            background-color: rgba(255, 255, 255, 0.9);
        }

        .dark .nav-fix {
            background-color: rgba(31, 41, 55, 0.95);
        }

        .heroSwiper .swiper-slide-active .title {
            opacity: 1;
            transform: translateY(0);
            transition: all 1.3s ease-out;
        }

        .heroSwiper .title {
            opacity: 0;
            transform: translateY(20px);
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: var(--theme);
            transition: 0.25s;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            transform: scale(1.2);
        }

        .swiper-pagination-bullet {
            background: var(--theme);
        }

        @keyframes dropdownMobile {
            0% {
                opacity: 0;
                transform: translateY(-12px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slideDown {
            animation: dropdownMobile .28s ease-out forwards;
        }
    </style>

    {{-- Ionicons --}}
    <script type="module"
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition duration-500">

    {{-- NAVBAR --}}
    @include('frontpage.partials.navbar')

    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    @include('frontpage.partials.footer')

    {{-- WA FLOATING --}}
    @include('frontpage.partials.whatsapp')

    {{-- Swiper JS --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Scripts --}}
    @include('frontpage.js.swiper')
    @include('frontpage.js.darkmode')
    <script>
function handleMenuClick(event, section) {
    if (!section) return true;

    const isHome = window.location.pathname === "/";

    if (!isHome) {
        window.location.href = `/?section=${section}`;
        return false;
    }

    event.preventDefault();
    const target = document.getElementById(section);
    if (!target) return false;

    const top = target.getBoundingClientRect().top + window.pageYOffset - 90;

    window.scrollTo({
        top,
        behavior: 'smooth'
    });

    return false;
}

// Auto Scroll setelah Redirect
document.addEventListener("DOMContentLoaded", () => {
    const section = new URLSearchParams(window.location.search).get('section');
    if (!section) return;

    setTimeout(() => {
        const target = document.getElementById(section);
        if (target) {
            const top = target.getBoundingClientRect().top + window.pageYOffset - 90;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    }, 450);
});
</script>

</body>

</html>