@extends('layouts.canteen')

@section('content')

<h2 class="text-2xl font-extrabold mb-6 text-gray-800 dark:text-gray-100 tracking-wide">
    Tambah Staff Kantin
</h2>

<form action="{{ route('kantin.staff.store') }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg space-y-5 transition">

    @csrf

    {{-- HIDDEN CANTEEN ID --}}
    <input type="hidden" name="canteen_id" value="{{ auth('kantin')->user()->canteen_id }}">

    {{-- INPUT NAMA --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Nama Staff</label>
        <input type="text" 
               name="nama_staf"
               required
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 
                      text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme focus:border-theme transition"
               placeholder="Masukkan nama staf...">
    </div>

    {{-- INPUT EMAIL --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Email</label>
        <input type="email" 
               name="email"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 
                      text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition"
               placeholder="email@example.com">
    </div>

    {{-- INPUT TELEPON --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Telepon</label>
        <input type="text" 
               name="telepon"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 
                      text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition"
               placeholder="08xxxxxxxxxx">
    </div>

    {{-- JABATAN --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Jabatan</label>
        <select name="jabatan"
                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                       bg-gray-50 dark:bg-gray-700 
                       text-gray-800 dark:text-gray-100
                       focus:ring-2 focus:ring-theme transition">
            <option value="kasir">Kasir</option>
            <option value="manager">Manager</option>
        </select>
    </div>

    {{-- PASSWORD --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Password</label>
        <input type="password" 
               name="password"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 
                      text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition"
               placeholder="Minimal 6 karakter">
    </div>

    {{-- FOTO + PREVIEW --}}
    <div>
        <label class="font-semibold text-gray-700 dark:text-gray-200">Foto Staff</label>

        {{-- PREVIEW BOX --}}
        <div class="w-32 h-32 rounded-xl overflow-hidden shadow-md 
                    bg-gray-200 dark:bg-gray-700 flex items-center justify-center mb-3">
            <img id="preview-image" 
                 src="{{ asset('images/default-user.png') }}" 
                 class="w-full h-full object-cover hidden">
            
            <ion-icon id="preview-icon" name="camera-outline" 
                      class="text-4xl text-gray-500 dark:text-gray-300"></ion-icon>
        </div>

        {{-- INPUT --}}
        <input type="file" 
               name="foto"
               id="foto-input"
               accept="image/*"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 
                      text-gray-800 dark:text-gray-200 
                      focus:ring-2 focus:ring-theme transition">

        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maks 2MB • JPG/PNG</p>
    </div>

    {{-- BUTTON --}}
    <button class="w-full px-4 py-3 bg-theme text-white rounded-xl shadow-md 
                   hover:opacity-90 transition font-semibold tracking-wide">
        Simpan Staff
    </button>

</form>

{{-- JS PREVIEW FOTO --}}
<script>
    const fotoInput = document.getElementById('foto-input');
    const previewImg = document.getElementById('preview-image');
    const previewIcon = document.getElementById('preview-icon');

    fotoInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                previewIcon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
