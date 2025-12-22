<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $yayasan->nama ?? 'Aplikasi eRapor' }}</title>
    <meta name="theme-color" content="{{ $yayasan->warna_tema ?? '#3b82f6' }}">
    <!-- 🌟 Dynamic Favicon dari Yayasan -->
    @if(!empty($yayasan?->logo) && file_exists(public_path('uploads/yayasan/'.$yayasan->logo)))
    <link rel="icon" type="image/png" href="{{ asset('uploads/yayasan/'.$yayasan->logo) }}">
    <link rel="shortcut icon" href="{{ asset('uploads/yayasan/'.$yayasan->logo) }}" type="image/x-icon">
    @else
    <!-- Fallback Default -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif


    {{-- Tailwind & Ionicons --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- Animasi dan style tambahan --}}
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.4s ease-out forwards;
        }

        .animate-slide-down {
            animation: slide-down 0.3s ease-out forwards;
        }

        /* Shadow lembut */
        .soft-shadow {
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
        }

        /* Hover gradient link */
        .nav-link:hover {
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            color: white !important;
            border-radius: 8px;
            padding: 6px 10px;
        }

        @media (max-width: 768px) {
            #mobile-menu {
                position: relative;
                z-index: 40;
                background: white;
                border-bottom: 1px solid #e5e7eb;
                animation: slide-down 0.3s ease-out;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-indigo-100 min-h-screen flex flex-col font-sans">

    <!-- 🌈 NAVBAR -->
    <nav class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-700 text-white px-6 py-3 shadow-lg flex justify-between items-center animate-fade-in">
        <!-- Logo & Judul -->
        <div class="flex items-center gap-2 font-bold text-lg tracking-wide">
            <ion-icon name="school-outline" class="text-2xl"></ion-icon>
            <span>
        {{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}
    </span>
        </div>

        <!-- 🖥 Menu Desktop -->
        <div class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('guru.dashboard') }}" class="nav-link flex items-center gap-1 transition">
                <ion-icon name="home-outline"></ion-icon> Dashboard
            </a>

            @if(Route::has('guru.nilai'))
            <a href="{{ route('guru.nilai') }}" class="nav-link flex items-center gap-1 transition">
                <ion-icon name="document-text-outline"></ion-icon> Nilai
            </a>
            @endif

            @if(Route::has('guru.kokurikuler'))
            <a href="{{ route('guru.kokurikuler') }}" class="nav-link flex items-center gap-1 transition">
                <ion-icon name="sparkles-outline"></ion-icon> Ko-Kurikuler
            </a>
            @endif

            @if(Route::has('guru.nilai.ekskul'))
            <a href="{{ route('guru.nilai.ekskul') }}" class="nav-link flex items-center gap-1 transition">
                <ion-icon name="football-outline"></ion-icon> Ekskul
            </a>
            @endif

            @if(Route::has('guru.wali'))
            <a href="{{ route('guru.wali') }}" class="nav-link flex items-center gap-1 transition">
                <ion-icon name="clipboard-outline"></ion-icon> Wali Kelas
            </a>
            @endif
        </div>

        <!-- 👤 Profil & Logout -->
        <div class="flex items-center gap-3">
            <div class="hidden sm:flex flex-col text-right">
                <span class="text-sm font-medium">{{ session('guru_nama') ?? 'Guru' }}</span>
                <span class="text-xs opacity-80">{{ session('guru_jabatan') ?? 'User' }}</span>
            </div>

            <!-- Tombol Logout -->
            <form action="{{ route('guru.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-md text-sm flex items-center gap-1 transition-all shadow-md">
                    <ion-icon name="log-out-outline"></ion-icon> Keluar
                </button>
            </form>

            <!-- Tombol Menu Mobile -->
            <button id="menu-toggle" class="md:hidden text-white text-3xl ml-2 focus:outline-none">
                <ion-icon name="menu-outline"></ion-icon>
            </button>
        </div>
    </nav>

    <!-- 📱 MENU MOBILE -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-md border-b px-6 py-4">
        <ul class="space-y-3 text-gray-700 text-base ">
            <li><a href="{{ route('guru.dashboard') }}" class="flex items-center gap-2 hover:text-indigo-600 transition"><ion-icon name="home-outline"></ion-icon> Dashboard</a></li>
            <li><a href="{{ route('guru.nilai') }}" class="flex items-center gap-2 hover:text-indigo-600 transition"><ion-icon name="document-text-outline"></ion-icon> Nilai</a></li>
            <li><a href="{{ route('guru.nilai.kokurikuler') }}" class="flex items-center gap-2 hover:text-indigo-600 transition"><ion-icon name="sparkles-outline"></ion-icon> Ko-Kurikuler</a></li>
            <li><a href="{{ route('guru.nilai.ekskul') }}" class="flex items-center gap-2 hover:text-indigo-600 transition"><ion-icon name="football-outline"></ion-icon> Ekskul</a></li>
            <li><a href="{{ route('guru.wali') }}" class="flex items-center gap-2 hover:text-indigo-600 transition"><ion-icon name="clipboard-outline"></ion-icon> Wali Kelas</a></li>
        </ul>
    </div>

    <!-- 📄 KONTEN UTAMA -->
    <main class="flex-1 w-full max-w-6xl mx-auto mt-6 bg-white/90 backdrop-blur-sm soft-shadow rounded-2xl p-6 animate-fade-in">
        @yield('content')
    </main>

    <!-- ⚙️ FOOTER -->
    <footer class="text-center py-5 text-sm text-gray-500 mt-10 border-t border-gray-200">
        <p>
            © {{ date('Y') }} <span class="text-indigo-600 font-semibold">{{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}</span><br>
            <span class="text-xs">Dikelola oleh Sistem e-Rapor Kurikulum Merdeka</span>
        </p>
    </footer>

    <!-- 📜 SCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const toggle = document.getElementById("menu-toggle");
            const menu = document.getElementById("mobile-menu");

            toggle.addEventListener("click", () => {
                const icon = toggle.querySelector("ion-icon");
                menu.classList.toggle("hidden");
                icon.setAttribute("name", menu.classList.contains("hidden") ? "menu-outline" : "close-outline");

                if (!menu.classList.contains("hidden")) {
                    menu.classList.add("animate-slide-down");
                }
            });
        });
    </script>
</body>

</html>