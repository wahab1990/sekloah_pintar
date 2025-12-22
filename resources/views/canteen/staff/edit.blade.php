@extends('layouts.canteen')

@section('content')

<h2 class="text-2xl font-extrabold mb-6 text-gray-800 dark:text-gray-100 tracking-wide">
    Edit Data Staff Kantin
</h2>

<form action="{{ route('kantin.staff.update', $staff->id) }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg space-y-5 transition">

    @csrf

    {{-- KANTIN (LOCKED) --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">
            Kantin
        </label>

        <input type="text" 
               value="{{ auth('kantin')->user()->canteen->nama }}"
               disabled
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-100 dark:bg-gray-700 
                      text-gray-600 dark:text-gray-300 cursor-not-allowed">
    </div>

    {{-- NAMA STAFF --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Nama Staff</label>
        <input type="text" 
               name="nama_staf" 
               value="{{ old('nama_staf', $staff->nama_staf) }}"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 
                      focus:ring-2 focus:ring-theme transition">
    </div>

    {{-- EMAIL --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Email</label>
        <input type="email" 
               name="email"
               value="{{ old('email', $staff->email) }}"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition">
    </div>

    {{-- TELEPON --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Telepon</label>
        <input type="text" 
               name="telepon"
               value="{{ old('telepon', $staff->telepon) }}"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition">
    </div>

    {{-- JABATAN --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Jabatan</label>
        <select name="jabatan"
                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                       bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100
                       focus:ring-2 focus:ring-theme transition">
            <option value="kasir"   {{ $staff->jabatan == 'kasir' ? 'selected' : '' }}>Kasir</option>
            <option value="manager" {{ $staff->jabatan == 'manager' ? 'selected' : '' }}>Manager</option>
        </select>
    </div>

    {{-- PASSWORD BARU --}}
    <div class="space-y-1">
        <label class="font-semibold text-gray-700 dark:text-gray-200">
            Password Baru 
            <span class="text-xs text-gray-500 dark:text-gray-400">(kosongkan jika tidak ingin mengubah)</span>
        </label>
        <input type="password"
               name="password"
               class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100
                      focus:ring-2 focus:ring-theme transition"
               placeholder="Isi jika ingin ganti password">
    </div>

    {{-- FOTO STAFF --}}
    <div class="space-y-2">
        <label class="font-semibold text-gray-700 dark:text-gray-200">Foto Staff</label>

        {{-- PREVIEW --}}
        <div class="w-32 h-32 rounded-full overflow-hidden shadow-md bg-gray-200 dark:bg-gray-700 mb-2 flex items-center justify-center">
            <img id="preview-image" 
                 src="{{ $staff->foto ? asset('storage/'.$staff->foto) : asset('images/default-user.png') }}"
                 class="w-full h-full object-cover">
        </div>

        {{-- INPUT --}}
        <input type="file" 
               name="foto"
               id="foto-input"
               accept="image/*"
               class="w-full p-2 rounded-xl border border-gray-300 dark:border-gray-600 
                      bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200
                      focus:ring-2 focus:ring-theme transition">
    </div>

    {{-- BUTTON --}}
    <button class="w-full px-4 py-3 bg-theme text-white rounded-xl shadow-md 
                   hover:opacity-90 transition font-semibold tracking-wide">
        Update Staff
    </button>
</form>

{{-- JS PREVIEW --}}
<script>
    const fotoInput = document.getElementById('foto-input');
    const previewImg = document.getElementById('preview-image');

    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => previewImg.src = e.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection
