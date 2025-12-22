<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Login Guru - {{ $yayasan->nama ?? 'Aplikasi eRapor' }}</title>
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
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.6s ease-out forwards;
        }

        /* 🧩 Layout khusus mobile */
        @media (max-width: 768px) {

            /* ✨ Hilangkan card, buat layout fullscreen */
            .login-card {
                background: transparent !important;
                box-shadow: none !important;
                padding: 0 !important;
                width: 100% !important;
                border-radius: 0 !important;
                backdrop-filter: none !important;
                margin: 0 !important;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                animation: slide-up 0.6s ease-out both;
            }

            /* 🧩 Header Mobile */
            .mobile-header {
                display: flex !important;
                flex-direction: column;
                align-items: center;
                text-align: center;
                margin-bottom: 2rem;
                animation: fade-in 0.8s ease-out both;
            }

            /* 🌈 Container Fullscreen */
            .mobile-container {
                background: linear-gradient(135deg, #4f46e5, #7c3aed);
                color: white;
                min-height: 100vh;
                padding: 2rem 1.5rem;
                position: relative;
                overflow-y: auto;
            }

            /* 💡 Input Transparan */
            .mobile-input {
                background-color: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.25);
                border-radius: 0.75rem;
                color: white;
                transition: all 0.3s ease;
                font-size: 0.95rem;
            }

            .mobile-input::placeholder {
                color: rgba(255, 255, 255, 0.75);
            }

            .mobile-input:focus {
                outline: none;
                background-color: rgba(255, 255, 255, 0.22);
                border-color: rgba(255, 255, 255, 0.6);
                box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.4);
            }

            /* 👁️ Label */
            label {
                color: rgba(255, 255, 255, 0.9) !important;
            }

            /* 🚀 Tombol Login */
            #login-btn {
                background: linear-gradient(to right, #6366f1, #8b5cf6);
                border: none;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
            }

            #login-btn:active {
                transform: scale(0.97);
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            }

            /* 🧭 Footer */
            footer,
            .mobile-footer {
                color: rgba(255, 255, 255, 0.7);
                font-size: 0.8rem;
                text-align: center;
                margin-top: 2rem;
            }

            /* 🌠 Animasi masuk */
            @keyframes slide-up {
                from {
                    transform: translateY(40px);
                    opacity: 0;
                }

                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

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

            /* ✨ Spinner posisi lebih baik di mobile */
            #login-spinner {
                right: 1.5rem !important;
            }

            /* 🪶 Ionicons warna */
            ion-icon {
                color: rgba(255, 255, 255, 0.85) !important;
            }

            /* 🎯 Perataan tengah */
            form#login-form {
                max-width: 100%;
            }
        }
    </style>
    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }
    </style>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-indigo-700 relative overflow-hidden">

    <!-- ✨ Dekorasi Background -->
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.toptal.com/designers/subtlepatterns/patterns/memphis-mini.png')]"></div>
    <div class="absolute w-64 h-64 bg-white opacity-20 rounded-full -top-20 -left-20 blur-3xl animate-pulse"></div>
    <div class="absolute w-72 h-72 bg-purple-200 opacity-10 rounded-full bottom-0 right-0 blur-2xl animate-pulse"></div>

    <!-- 🪄 Form Login -->
    <form
        id="login-form"
        action="{{ route('guru.login.post') }}"
        method="POST"
        class="login-card relative z-10 bg-white/90 backdrop-blur-md shadow-2xl rounded-2xl p-8 w-96 animate-fade-in md:my-0 my-10 md:bg-white/90 mobile-container">
        @csrf

        <!-- Header Desktop -->
        <div class="hidden md:flex flex-col items-center mb-6">
            <div class=" p-3 rounded-full mb-3">
                <ion-icon name="school-outline" class="text-7xl text-indigo-600"></ion-icon>
            </div>
            <h2 class="text-2xl font-bold text-indigo-700">Login Portal Guru</h2>
            <p class="text-sm text-gray-500">Sistem eRapor {{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}</p>
        </div>

        <!-- Header Mobile -->
        <div class="mobile-header hidden flex-col items-center text-center mb-8">
            <div class=" p-3 rounded-full mb-3">
                <ion-icon name="school-outline" class="text-8xl text-white"></ion-icon>
            </div>
            <h2 class="text-2xl font-bold">Login Portal Guru</h2>
            <p class="text-sm opacity-90">{{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }}</p>
        </div>

        <!-- Error -->
        @if ($errors->has('login'))
        <div
            class="relative flex items-start md:items-center gap-3 p-4 mb-4 
           bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl shadow-lg 
           animate-slide-down">
            <div class="flex-shrink-0 mt-0.5 md:mt-0">
                <ion-icon name="alert-circle-outline" class="text-2xl animate-pulse"></ion-icon>
            </div>
            <div class="flex-1">                
                <p class="text-xs md:text-sm opacity-90">{{ $errors->first('login') }}</p>
            </div>
            <button
                onclick="this.parentElement.remove()"
                class="absolute top-2 right-2 text-white/70 hover:text-white transition"
                title="Tutup">
                <ion-icon name="close-outline" class="text-xl"></ion-icon>
            </button>
        </div>
        @endif

        <!-- Input Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium md:text-gray-700 mb-1">Email</label>
            <div class="relative">
                <ion-icon name="mail-outline" class="absolute left-3 top-2.5 text-gray-400 md:text-gray-400 text-white"></ion-icon>
                <input
                    type="email"
                    name="email"
                    required
                    placeholder="guru@email.com"
                    class="w-full pl-10 pr-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none md:mobile-input mobile-input">
            </div>
        </div>

        <!-- Input Password -->
        <div class="mb-6">
            <label class="block text-sm font-medium md:text-gray-700 mb-1">Password</label>
            <div class="relative">
                <ion-icon name="lock-closed-outline" class="absolute left-3 top-2.5 text-gray-400 md:text-gray-400 text-white"></ion-icon>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full pl-10 pr-10 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none md:mobile-input mobile-input"
                    id="password-input">
                <button type="button" id="toggle-password" class="absolute right-3 top-2.5 text-gray-400 hover:text-indigo-500 md:text-gray-400 text-white">
                    <ion-icon name="eye-outline"></ion-icon>
                </button>
            </div>
        </div>

        <!-- Tombol Login -->
        <button
            id="login-btn"
            type="submit"
            class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-2 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:-translate-y-0.5 relative">
            <ion-icon name="log-in-outline" class="text-lg" id="login-icon"></ion-icon>
            <span id="login-text">Masuk</span>

            <!-- Spinner -->
            <svg id="login-spinner" class="hidden animate-spin h-5 w-5 text-white absolute right-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
        </button>

        <!-- Footer -->
        <p class="text-center text-xs md:text-gray-500 text-white/80 mt-6">
            © {{ date('Y') }}  {{ $yayasan->nama ?? 'Yayasan Nurul Bayan' }} • eRapor v1.0 by Rumah Aplikasi
        </p>
    </form>

    <!-- ⚙️ Script -->
    <script>
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password-input');
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            togglePassword.querySelector('ion-icon')
                .setAttribute('name', type === 'password' ? 'eye-outline' : 'eye-off-outline');
        });

        const loginForm = document.getElementById('login-form');
        const loginBtn = document.getElementById('login-btn');
        const loginText = document.getElementById('login-text');
        const loginIcon = document.getElementById('login-icon');
        const spinner = document.getElementById('login-spinner');

        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            loginText.textContent = 'Memproses...';
            loginIcon.classList.add('hidden');
            spinner.classList.remove('hidden');
            loginBtn.classList.add('cursor-not-allowed', 'opacity-80');
            loginBtn.disabled = true;
            setTimeout(() => loginForm.submit(), 1500);
        });
    </script>
</body>

</html>