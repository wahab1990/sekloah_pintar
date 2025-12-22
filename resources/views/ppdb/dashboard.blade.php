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
    <div class="border rounded-lg px-3 py-3 text-xs bg-slate-50 space-y-2">

        <div class="flex justify-between items-start">
            <div>
                <div class="font-semibold">{{ $pd->nama_lengkap }}</div>
                <div class="text-[11px] text-gray-500">
                    Kode: {{ $pd->kode_pendaftaran }} • Status: {{ strtoupper($pd->status) }}
                </div>
            </div>

            {{-- BADGE STATUS --}}
            <span class="px-2 py-0.5 rounded text-[10px] font-semibold
                @if($pd->status === 'baru') bg-gray-200 text-gray-700
                @elseif($pd->status === 'proses_verifikasi') bg-yellow-100 text-yellow-700
                @elseif($pd->status === 'daftar_ulang') bg-blue-100 text-blue-700
                @elseif($pd->status === 'selesai') bg-green-100 text-green-700
                @else bg-slate-200 text-slate-700 @endif
            ">
                {{ strtoupper($pd->status) }}
            </span>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="flex gap-2">

            {{-- TOMBOL KE HALAMAN BAYAR --}}
            @if (
                $pd->status === 'baru' ||
                $pd->status === 'daftar_ulang'
            )
                <a href="{{ route('ppdb.keuangan', ['siswa_ppdb_id' => $pd->id]) }}"
                   class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700
                          text-white py-2 rounded-md text-xs font-semibold">
                    💳 Bayar Tagihan
                </a>
            @endif

            {{-- OPSIONAL: DETAIL --}}
            <a href="{{ route('ppdb.show', $pd->id) }}"
               class="flex-1 text-center bg-slate-200 hover:bg-slate-300
                      text-slate-700 py-2 rounded-md text-xs font-semibold">
                Detail
            </a>

        </div>
    </div>
@endforeach

                </div>
            @endif
        </div>
    </div>
</body>
</html>
