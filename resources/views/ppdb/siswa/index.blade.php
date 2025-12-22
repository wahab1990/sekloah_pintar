@extends('ppdb.layout')

@section('content')

<div class="min-h-screen px-4 py-6">

    {{-- SUCCESS ALERT --}}
    @if (session('success'))
    <div class="bg-green-100 dark:bg-green-800 border-l-4 border-green-600 dark:border-green-500 text-green-700 dark:text-green-100 p-3 rounded-lg mb-4 text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- TITLE --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-extrabold text-gray-800 dark:text-white flex gap-2 items-center">
                <ion-icon name="people-outline" class="text-green-600 dark:text-green-400"></ion-icon>
                Data Calon Siswa
            </h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kelola pendaftaran calon santri keluarga Anda</p>
        </div>

        {{-- ADD BUTTON --}}
        <a href="{{ route('ppdb.siswa.create') }}"
            class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-4 py-2 rounded-full shadow-md text-xs font-semibold flex items-center gap-1 
            hover:scale-105 active:scale-95 transition">
            <ion-icon name="person-add-outline" class="text-base"></ion-icon> Tambah
        </a>
    </div>

    {{-- EMPTY --}}
    @if ($siswas->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-10 text-center">
        <ion-icon name="file-tray-outline" class="text-gray-400 dark:text-gray-500 text-5xl mb-3"></ion-icon>
        <p class="font-medium text-gray-600 dark:text-gray-300">Belum ada calon siswa terdaftar</p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Silahkan mulai pendaftaran baru</p>
    </div>
    @else

    {{-- MOBILE RESPONSIVE CARDS --}}
    <div class="grid sm:hidden gap-4">
        @foreach ($siswas as $s)
        <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-md border border-gray-200 dark:border-gray-700
                    transition hover:shadow-lg hover:-translate-y-1 duration-200">

            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-base">{{ $s->nama_lengkap }}</h3>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                        <ion-icon name="school-outline" class="text-sm"></ion-icon>
                        {{ strtoupper($s->lembaga?->nama ?? '-') }}
                    </p>
                </div>

                @include('ppdb.partials.status-badge-iconic', ['status' => $s->status])
            </div>

            {{-- ACTIONS --}}
            <div class="flex justify-end items-center gap-4 mt-4 text-xs font-semibold">

                {{-- Detail --}}
                <a href="{{ route('ppdb.siswa.show', $s->id) }}"
                    class="flex items-center gap-1 text-blue-600 dark:text-blue-400 hover:underline">
                    <ion-icon name="eye-outline"></ion-icon> Detail
                </a>

                {{-- Edit + Hapus hanya status BARU --}}
                @if ($s->status === 'baru')
                <a href="{{ route('ppdb.siswa.edit', $s->id) }}"
                    class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400 hover:underline">
                    <ion-icon name="create-outline"></ion-icon> Edit
                </a>

                <form action="{{ route('ppdb.siswa.destroy', $s->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf @method('DELETE')
                    <button class="flex items-center gap-1 text-red-600 dark:text-red-400 hover:underline">
                        <ion-icon name="trash-outline"></ion-icon> Hapus
                    </button>
                </form>
                @endif

            </div>

        </div>
        @endforeach
    </div>


    {{-- DESKTOP TABLE --}}
    <div class="hidden sm:block bg-white dark:bg-gray-800 rounded-2xl shadow-md p-5 border border-gray-200 dark:border-gray-700">

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b text-gray-600 dark:text-gray-400 text-xs uppercase">
                    <th class="py-3 text-left">Nama</th>
                    <th class="py-3 text-left">Lembaga</th>
                    <th class="py-3 text-left">Status</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700 dark:text-gray-200">
                @foreach ($siswas as $s)
                <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <td class="py-3 font-semibold">{{ $s->nama_lengkap }}</td>
                    <td class="uppercase">{{ $s->lembaga?->nama ?? '-' }}</td>
                    <td>@include('ppdb.partials.status-badge-iconic', ['status' => $s->status])</td>

                    <td class="py-3">
                        <div class="flex justify-center gap-2">

                            {{-- Detail --}}
                            <a href="{{ route('ppdb.siswa.show', $s->id) }}"
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-50 dark:bg-blue-900 text-blue-600 dark:text-blue-300 hover:bg-blue-600 hover:text-white dark:hover:bg-blue-700 transition shadow-sm"
                                title="Detail">
                                <ion-icon name="eye-outline"></ion-icon>
                            </a>
                            <a href="{{ route('ppdb.kartu.cetak', $s->id) }}"
                                class="inline-flex items-center gap-1 px-3 py-1 bg-green-600 text-white rounded text-xs shadow hover:bg-green-700">
                                <ion-icon name="print-outline"></ion-icon>
                                Cetak Kartu PPDB
                            </a>

                            {{-- Edit & Hapus hanya BARU --}}
                            @if ($s->status !== 'selesai')
                            <a href="{{ route('ppdb.siswa.edit', $s->id) }}"
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-emerald-50 dark:bg-emerald-900 
                            text-emerald-600 dark:text-emerald-300 hover:bg-emerald-600 hover:text-white 
                            dark:hover:bg-emerald-700 transition shadow-sm"
                                title="Kelola Data PPDB">
                                <ion-icon name="create-outline"></ion-icon>
                            </a>


                            <form action="{{ route('ppdb.siswa.destroy', $s->id) }}" method="POST"
                                onsubmit="return confirm('Hapus data?')">
                                @csrf @method('DELETE')
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-red-50 dark:bg-red-900 text-red-600 dark:text-red-300 hover:bg-red-600 hover:text-white dark:hover:bg-red-700 transition shadow-sm"
                                    title="Hapus">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    @endif

</div>

@endsection