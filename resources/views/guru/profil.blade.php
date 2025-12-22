@extends('guru.layout')

@section('content')


{{-- TITLE --}}
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-indigo-700 dark:text-indigo-300 flex items-center gap-2">
        <ion-icon name="person-circle-outline" class="text-3xl"></ion-icon>
        Profil Guru
    </h2>

    <a href="{{ route('guru.dashboard') }}"
        class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
        <ion-icon name="arrow-back-outline"></ion-icon>
        Kembali
    </a>
</div>


{{-- ALERT SUCCESS --}}
@if(session('success'))
<div class="flex items-center gap-2 p-3 rounded-md text-sm text-white bg-emerald-600 shadow">
    <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
    {{ session('success') }}
</div>
@endif

{{-- ALERT ERROR --}}
@if($errors->any())
<div class="flex items-center gap-2 p-3 rounded-md text-sm text-white bg-rose-600 shadow">
    <ion-icon name="alert-circle-outline" class="text-lg"></ion-icon>
    {{ $errors->first() }}
</div>
@endif


{{-- =================== FORM INFO GURU =================== --}}
<form action="{{ route('guru.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="flex flex-col md:flex-row gap-6 md:items-start items-center">

        {{-- FOTO GURU --}}
        <div class="flex flex-col items-center gap-3 w-full md:w-40">
            <img id="previewFoto"
                src="{{ $guru?->foto_url ?? asset('images/default-guru.png') }}"
                class="w-28 h-28 rounded-full border-4 border-indigo-200 dark:border-gray-600 shadow-md object-cover transition" />

            <input type="file" name="foto" accept="image/*"
                class="block w-full text-xs cursor-pointer text-gray-700 dark:text-gray-300
                       bg-gray-100 dark:bg-gray-700 border rounded-md
                       file:bg-indigo-600 file:text-white file:rounded-md
                       file:px-3 file:py-1 file:border-none" 
                onchange="previewImage(event)">
        </div>

        {{-- INPUT DATA --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 flex-1 w-full">

            @php
                $fields = [
                    'nama' => 'Nama Lengkap',
                    'email' => 'Email',
                    'telepon' => 'No Telepon',
                    'tempatlahir' => 'Tempat Lahir',
                    'tanggallahir' => 'Tanggal Lahir'
                ];
            @endphp

            @foreach($fields as $key => $label)
            <div>
                <label class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $label }}</label>
                <input 
                    type="{{ $key == 'email' ? 'email' : ($key == 'tanggallahir' ? 'date' : 'text') }}"
                    name="{{ $key }}" 
                    value="{{ old($key, $guru->$key) }}"
                    class="w-full mt-1 px-3 py-2 text-sm
                           rounded-lg bg-gray-100 dark:bg-gray-700
                           text-gray-800 dark:text-gray-100
                           border border-gray-300 dark:border-gray-600
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-600">
            </div>
            @endforeach

            {{-- JENIS KELAMIN --}}
            <div>
                <label class="text-xs font-semibold text-gray-700 dark:text-gray-300">Jenis Kelamin</label>
                <select name="jk"
                    class="w-full mt-1 px-3 py-2 text-sm rounded-lg
                           bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white
                           border border-gray-300 dark:border-gray-600
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-600">
                    <option value="L" @selected($guru->jk=='L')>Laki-laki</option>
                    <option value="P" @selected($guru->jk=='P')>Perempuan</option>
                </select>
            </div>

            {{-- ALAMAT FULL WIDTH --}}
            <div class="sm:col-span-2">
                <label class="text-xs font-semibold text-gray-700 dark:text-gray-300">Alamat</label>
                <textarea name="alamat" rows="2"
                    class="w-full mt-1 px-3 py-2 rounded-lg text-sm
                           bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100
                           border border-gray-300 dark:border-gray-600
                           focus:ring-2 focus:ring-indigo-500">{{ old('alamat', $guru->alamat) }}</textarea>
            </div>
        </div>
    </div>

    <div class="pt-2 flex justify-end">
        <button
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700
                   text-white text-sm px-6 py-2 rounded-lg shadow-lg
                   transition transform hover:-translate-y-0.5">
            <ion-icon name="save-outline" class="text-lg"></ion-icon>
            Simpan Perubahan
        </button>
    </div>
</form>

{{-- 🔥 Preview Foto Script --}}
<script>
    function previewImage(event) {
        const img = document.getElementById('previewFoto');
        img.src = URL.createObjectURL(event.target.files[0]);
        img.onload = () => URL.revokeObjectURL(img.src);
    }
</script>

<br>

{{-- =================== PASSWORD =================== --}}
<hr class="border-gray-300 dark:border-gray-700">
<br>
<h3 class="font-semibold dark:text-gray-200 flex items-center gap-2 mb-2">
    <ion-icon name="lock-closed-outline"></ion-icon>
    Ubah Password
</h3>

<form action="{{ route('guru.profil.password') }}" method="POST" class="space-y-4 text-sm">
    @csrf

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="text-gray-700 dark:text-gray-300">Password Baru</label>
            <input type="password" name="password"
                class="w-full px-3 py-2 mt-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-rose-500"
                required>
        </div>

        <div>
            <label class="text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="w-full px-3 py-2 mt-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-rose-500"
                required>
        </div>
    </div>

    <div class="text-right pt-2">
        <button
            class="flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2 rounded-lg shadow-md transition">
            <ion-icon name="shield-checkmark-outline" class="text-lg"></ion-icon>
            Perbarui Password
        </button>
    </div>
</form>

@endsection