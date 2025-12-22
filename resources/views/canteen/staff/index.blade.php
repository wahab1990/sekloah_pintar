@extends('layouts.canteen')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-extrabold text-gray-800 dark:text-gray-100 tracking-wide">
        Data Staff Kantin
    </h2>

    <a href="{{ route('kantin.staff.create') }}"
        class="px-4 py-2 bg-theme text-white rounded-xl shadow-md hover:opacity-90 transition flex items-center gap-2">
        <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
        Tambah Staff
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">

    <table class="w-full text-left">
        <thead>
            <tr class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <th class="p-4 font-semibold">Foto</th>
                <th class="p-4 font-semibold">Nama</th>
                <th class="p-4 font-semibold">Email</th>
                <th class="p-4 font-semibold">Telepon</th>
                <th class="p-4 font-semibold">Jabatan</th>
                <th class="p-4 font-semibold text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($staff as $s)
            <tr class="group border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                {{-- FOTO --}}
                <td class="p-4">
                    @if($s->foto)
                        <img src="{{ asset('storage/'.$s->foto) }}"
                             class="h-12 w-12 rounded-full object-cover shadow-md ring-2 ring-theme">
                    @else
                        <div class="h-12 w-12 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                            <ion-icon name="person-circle-outline" class="text-3xl text-gray-600 dark:text-gray-300"></ion-icon>
                        </div>
                    @endif
                </td>

                {{-- NAMA --}}
                <td class="p-4 font-semibold text-gray-800 dark:text-gray-200">
                    {{ $s->nama_staf }}
                </td>

                {{-- EMAIL --}}
                <td class="p-4 text-gray-600 dark:text-gray-300">
                    {{ $s->email }}
                </td>

                {{-- TELEPON --}}
                <td class="p-4 text-gray-600 dark:text-gray-300">
                    {{ $s->telepon ?? '-' }}
                </td>

                {{-- JABATAN --}}
                <td class="p-4">
                    <span class="
                        px-3 py-1 rounded-full text-xs font-semibold capitalize
                        @if($s->jabatan == 'manager')
                            bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-200
                        @else
                            bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200
                        @endif
                    ">
                        {{ $s->jabatan }}
                    </span>
                </td>

                {{-- AKSI --}}
                <td class="p-4">
                    <div class="flex items-center justify-center gap-4">

                        {{-- Tombol Edit --}}
                        <a href="{{ route('kantin.staff.edit', $s->id) }}"
                           class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 
                                  rounded-full hover:scale-110 transition shadow-sm"
                           title="Edit">
                            <ion-icon name="create-outline" class="text-xl"></ion-icon>
                        </a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('kantin.staff.destroy', $s->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus staff ini?')">
                            @csrf
                            @method('DELETE')

                            <button
                                class="p-2 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300 
                                       rounded-full hover:scale-110 transition shadow-sm"
                                title="Hapus">
                                <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-gray-500 dark:text-gray-400">
                    Tidak ada staff terdaftar di kantin ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
