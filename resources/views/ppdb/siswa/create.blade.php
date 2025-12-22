@extends('ppdb.layout')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-6">

    {{-- TITLE --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 dark:text-gray-100 tracking-tight flex items-center justify-center gap-2">
            <ion-icon name="person-add-outline" class="text-green-600 dark:text-green-400 text-2xl"></ion-icon>
            Formulir Calon Siswa Baru
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            Isi data dasar siswa terlebih dahulu
        </p>
    </div>

    {{-- STEP --}}
    <div class="flex items-center justify-center gap-2 mb-6">
        <div class="w-7 h-7 rounded-full bg-green-600 text-white flex items-center justify-center text-xs font-bold">
            1
        </div>
        <div class="flex-1 h-1 bg-gray-300 dark:bg-gray-700 rounded-full">
            <div class="h-1 bg-green-600 rounded-full" style="width: 40%"></div>
        </div>
        <span class="text-[11px] text-gray-600 dark:text-gray-400 font-medium">Data Diri</span>
    </div>

    <form action="{{ route('ppdb.siswa.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white dark:bg-gray-900 shadow-xl dark:shadow-lg rounded-2xl p-6 sm:p-8 space-y-6">

        @csrf

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900 border-l-4 border-red-500 text-red-700 dark:text-red-300 text-sm p-3 rounded mb-2">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        {{-- NAMA --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                <ion-icon name="person-outline"></ion-icon> Nama Lengkap
            </label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 
                       focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm dark:text-white"
                required placeholder="Nama sesuai dokumen resmi">
        </div>

        {{-- JK & TGL LAHIR --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                    <ion-icon name="transgender-outline"></ion-icon> Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                    class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700
                           focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm dark:text-white"
                    required>
                    <option value="">Pilih</option>
                    <option value="L" @selected(old('jenis_kelamin')=='L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin')=='P')>Perempuan</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                    <ion-icon name="calendar-outline"></ion-icon> Tanggal Lahir
                </label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                    class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border
                           border-gray-300 dark:border-gray-700 focus:border-green-600 focus:ring-2 
                           focus:ring-green-600 text-sm dark:text-white" required>
            </div>
        </div>

        {{-- TEMPAT LAHIR --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                <ion-icon name="pin-outline"></ion-icon> Tempat Lahir
            </label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700
                       focus:border-green-600 focus:ring-2 focus:ring-green-600 text-sm dark:text-white" required>
        </div>

        {{-- ALAMAT --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                <ion-icon name="home-outline"></ion-icon> Alamat Singkat
            </label>
            <input type="text" name="alamat" value="{{ old('alamat') }}"
                placeholder="Jalan / Perumahan / Dusun"
                class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border
                       border-gray-300 dark:border-gray-700 text-sm
                       focus:border-green-600 focus:ring-2 focus:ring-green-600 dark:text-white"
                required>
        </div>

        {{-- SEKOLAH TUJUAN --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1">
                <ion-icon name="business-outline"></ion-icon> Lembaga Tujuan
            </label>
            <select name="lembaga_id"
                class="w-full p-3 rounded-xl bg-gray-50 dark:bg-gray-800 border
                       border-gray-300 dark:border-gray-700 focus:border-green-600
                       focus:ring-2 focus:ring-green-600 text-sm dark:text-white" required>
                <option value="">Pilih Lembaga</option>
                @foreach ($lembagas as $l)
                    <option value="{{ $l->id }}" @selected(old('lembaga_id')==$l->id)>
                        {{ $l->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- FOTO --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 flex justify-between items-center">
                <span class="flex items-center gap-1">
                    <ion-icon name="image-outline"></ion-icon> Foto Siswa (opsional)
                </span>
                <span class="text-[10px] text-gray-500 dark:text-gray-400">Max 2MB</span>
            </label>
            <input type="file" name="foto" accept="image/*"
                class="w-full p-3 text-xs rounded-xl bg-gray-50 dark:bg-gray-800
                       border border-gray-300 dark:border-gray-700 cursor-pointer
                       focus:ring-2 focus:ring-green-600 dark:text-gray-300">
        </div>

        {{-- SUBMIT --}}
        <button type="submit"
            class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:to-green-700
                   dark:from-green-700 dark:to-green-800 text-white py-3 rounded-2xl font-bold
                   text-sm shadow-lg hover:shadow-xl active:scale-95 transition-all flex items-center justify-center gap-2">
            Simpan & Lanjutkan
            <ion-icon name="arrow-forward-outline" class="text-lg"></ion-icon>
        </button>

    </form>

</div>

@endsection
