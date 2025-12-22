<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'PPDB Sekolah Nurul Bayan' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .badge {
            @apply text-[10px] px-2 py-1 rounded-full font-semibold;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white p-4 shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="{{ route('ppdb.dashboard') }}" class="font-bold text-sm sm:text-lg">
                PPDB Sekolah Nurul Bayan
            </a>

            @auth('ppdb')
            <form action="{{ route('ppdb.logout') }}" method="POST">
                @csrf
                <button class="text-xs bg-red-600 hover:bg-red-700 px-3 py-1 rounded-lg">
                    Logout
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto p-4 w-full">
        {{ $slot }}
    </main>

</body>
</html>
