<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard PPDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="max-w-4xl mx-auto py-6 px-4">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-lg font-bold">Dashboard PPDB</h1>
                <p class="text-xs text-gray-600">
                    Selamat datang, {{ $wali->nama }} ({{ $wali->no_hp }})
                </p>
            </div>
            <form action="{{ route('ppdb.logout') }}" method="POST">
                @csrf
                <button class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Keluar
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-4 mb-4">
            <h2 class="font-semibold text-sm mb-2">Data Pendaftaran Anak</h2>

            @if ($pendaftarans->isEmpty())
                <p class="text-xs text-gray-500">
                    Belum ada pendaftaran. Nanti di sini muncul daftar calon siswa.
                </p>
            @else
                <div class="space-y-2">
                    @foreach ($pendaftarans as $pd)
                        <div class="border rounded-lg px-3 py-2 text-xs flex justify-between items-center bg-slate-50">
                            <div>
                                <div class="font-semibold">{{ $pd->nama_lengkap }}</div>
                                <div class="text-[11px] text-gray-500">
                                    Kode: {{ $pd->kode_pendaftaran }} • Status: {{ strtoupper($pd->status) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>
