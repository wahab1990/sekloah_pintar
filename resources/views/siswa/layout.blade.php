<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- header --}}
    @include('siswa.partials.header')

    {{-- konten dari slot --}}
    <main class="flex-1 p-4 pb-24">
        {{ $slot }}
    </main>

    {{-- navbar --}}
    @include('siswa.partials.navbar')
</body>
</html>
