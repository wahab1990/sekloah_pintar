<x-siswa.layout title="Profil Siswa">
    @php
    $siswa = Auth::guard('siswa')->user();
    @endphp

    {{-- ========================= --}}
    {{-- 📋 INFORMASI AKUN --}}
    {{-- ========================= --}}
    <section x-data="{ openPassword: false, openEdit: false }" class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden fade-in">

        {{-- Header --}}
        <h3 class="px-5 py-3 font-semibold text-gray-700 flex items-center gap-2 border-b border-gray-100">
            <ion-icon name="information-circle-outline" class="text-[var(--warna-tema)] text-lg"></ion-icon>
            Informasi Akun
        </h3>

        {{-- Data --}}
        <div class="divide-y divide-gray-100">
            <div class="flex items-center justify-between px-5 py-4 text-sm text-gray-700">
                <div class="flex items-center gap-2">
                    <ion-icon name="person-outline" class="text-[var(--warna-tema)]"></ion-icon>
                    <span>Nama Lengkap</span>
                </div>
                <span class="font-medium text-gray-800">{{ $siswa->nama ?? '-' }}</span>
            </div>

            <div class="flex items-center justify-between px-5 py-4 text-sm text-gray-700">
                <div class="flex items-center gap-2">
                    <ion-icon name="call-outline" class="text-[var(--warna-tema)]"></ion-icon>
                    <span>Nomor HP Orang Tua</span>
                </div>
                <span class="font-medium text-gray-800">{{ $siswa->nis ?? '-' }}</span>
            </div>

            {{-- Password --}}
            <div class="flex items-center justify-between px-5 py-4 text-sm text-gray-700">
                <div class="flex items-center gap-2">
                    <ion-icon name="key-outline" class="text-[var(--warna-tema)]"></ion-icon>
                    <span>Password</span>
                </div>
                <button @click="openPassword = true"
                    class="text-[var(--warna-tema)] font-semibold hover:underline transition">
                    Ubah
                </button>
            </div>
        </div>

        {{-- ========================= --}}
        {{-- 🔐 MODAL UBAH PASSWORD --}}
        {{-- ========================= --}}
        <div x-show="openPassword" x-transition.opacity x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div @click.away="openPassword = false"
                x-transition.scale.origin.center
                class="bg-white w-11/12 max-w-md rounded-2xl shadow-2xl p-6 relative">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                        <ion-icon name="lock-closed-outline" class="text-[var(--warna-tema)]"></ion-icon>
                        Ubah Password
                    </h2>
                    <button @click="openPassword = false" class="text-gray-400 hover:text-red-500 transition">
                        <ion-icon name="close-outline" class="text-2xl"></ion-icon>
                    </button>
                </div>

                {{-- FORM AJAX --}}
                <form x-ref="formPassword"
                    @submit.prevent="
                    let formData = new FormData($refs.formPassword);
                    loading = true;
                    fetch('{{ route('siswa.password.update') }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    })
                    .then(res => res.text())
.then(text => {
    try {
        let data = JSON.parse(text);
        loading = false;
        message = data.message;
        success = data.success;
        if (data.success) {
            $refs.formPassword.reset();
            setTimeout(() => openPassword = false, 1000);
        }
    } catch (err) {
        loading = false;
        message = 'Terjadi kesalahan format respons.';
        console.error('Response bukan JSON:', text);
    }
})
;
                "
                    x-data="{ loading:false, message:'', success:null }"
                    class="space-y-4 text-left">

                    <div>
                        <label class="text-sm text-gray-600 font-medium">Password Lama</label>
                        <input type="password" name="password_lama"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 font-medium">Password Baru</label>
                        <input type="password" name="password_baru"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600 font-medium">Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                    </div>

                    {{-- Pesan Hasil --}}
                    <template x-if="message">
                        <p class="text-sm mt-2 font-medium" :class="success ? 'text-green-600' : 'text-red-600'"
                            x-text="message"></p>
                    </template>

                    {{-- Tombol --}}
                    <div class="flex justify-end mt-5 gap-3">
                        <button type="button" @click="openPassword = false"
                            class="px-4 py-2 rounded-lg text-gray-600 bg-gray-100 hover:bg-gray-200 transition text-sm font-medium">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-[var(--warna-tema)] text-white text-sm font-semibold shadow hover:opacity-90 transition flex items-center gap-1">
                            <ion-icon :name="loading ? 'sync-outline' : 'save-outline'" class="text-base"
                                :class="loading ? 'animate-spin' : ''"></ion-icon>
                            <span x-text="loading ? 'Menyimpan...' : 'Simpan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>


    {{-- ========================= --}}
    {{-- ✏️ UBAH PROFIL (MODAL) --}}
    {{-- ========================= --}}
    <section
        x-data="{
        openEdit: false,
        preview: '{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('images/default-avatar.png') }}',
        message: '',
        success: false
    }"
        class="bg-white rounded-2xl shadow-lg border border-gray-100 mt-8 p-6 fade-in text-center">

        {{-- Title --}}
        <h3 class="font-semibold text-gray-800 flex items-center justify-center gap-2 mb-3">
            <ion-icon name="people-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon>
            Edit Profil
        </h3>

        <p class="text-sm text-gray-500 mb-5">
            Perbarui informasi seperti nama, nomor HP, atau foto profil Anda.
        </p>

        {{-- Tombol buka modal --}}
        <button
            @click="openEdit = true"
            class="inline-flex items-center gap-2 bg-[var(--warna-tema)] text-white px-6 py-2.5 rounded-lg text-sm font-semibold shadow-md hover:opacity-90 active:scale-95 transition">
            <ion-icon name="create-outline" class="text-lg"></ion-icon>
            Edit Profil
        </button>

        {{-- 🌙 Modal Edit Profil --}}
        <div
            x-show="openEdit"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">

            <div
                @click.away="openEdit = false"
                x-transition.scale.origin.center
                class="bg-white w-11/12 max-w-md rounded-2xl shadow-2xl p-6 relative">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                        <ion-icon name="settings-outline" class="text-[var(--warna-tema)]"></ion-icon>
                        Ubah Profil
                    </h2>
                    <button @click="openEdit = false" class="text-gray-400 hover:text-red-500 transition">
                        <ion-icon name="close-outline" class="text-2xl text-white"></ion-icon>

                    </button>
                </div>

                {{-- FORM AJAX --}}
                <form
                    x-ref="formEdit"
                    @submit.prevent="
                    let formData = new FormData($refs.formEdit);
                    loading = true;
                    fetch('{{ route('siswa.profil.update') }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        loading = false;
                        message = data.message;
                        success = data.success;
                        if (data.success) {
                            setTimeout(() => openEdit = false, 1000);
                        }
                    })
                    .catch(() => {
                        loading = false;
                        message = 'Terjadi kesalahan, coba lagi.';
                    });
                "
                    x-data="{ loading:false }"
                    enctype="multipart/form-data"
                    class="space-y-4 text-left">

                    {{-- Nama Lengkap --}}
                    <div>
                        <label class="text-sm text-gray-600 font-medium">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2.5 text-sm 
                               focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                    </div>

                    {{-- Nomor HP --}}
                    <div>
                        <label class="text-sm text-gray-600 font-medium">Nomor HP Orang Tua</label>
                        <input type="text" name="orangtua_phone"
                            value="{{ old('orangtua_phone', $siswa->orangtua_phone) }}"
                            class="mt-1 w-full border border-gray-300 rounded-lg p-2.5 text-sm 
                               focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                    </div>

                    {{-- Foto Profil + Preview --}}
                    <div>
                        <label class="text-sm text-gray-600 font-medium">Foto Profil</label>
                        <div class="mt-2 flex items-center gap-4">
                            <img :src="preview"
                                class="w-14 h-14 rounded-full border border-gray-300 object-cover shadow">
                            <input type="file" name="foto" accept="image/*"
                                @change="preview = URL.createObjectURL($event.target.files[0])"
                                class="text-xs border border-gray-300 rounded-lg p-1.5 focus:ring-1 
                                   focus:ring-[var(--warna-tema)] focus:outline-none">
                        </div>
                    </div>

                    {{-- Pesan Feedback --}}
                    <template x-if="message">
                        <p class="text-sm mt-2 font-medium"
                            :class="success ? 'text-green-600' : 'text-red-600'"
                            x-text="message"></p>
                    </template>

                    {{-- Tombol --}}
                    <div class="flex justify-end mt-5 gap-3">
                        <button type="button" @click="openEdit = false"
                            class="px-4 py-2 rounded-lg text-gray-600 bg-gray-100 hover:bg-gray-200 
                               transition text-sm font-medium">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-[var(--warna-tema)] text-white text-sm font-semibold 
                               shadow hover:opacity-90 transition flex items-center gap-1">
                            <ion-icon :name="loading ? 'sync-outline' : 'save-outline'"
                                class="text-base"
                                :class="loading ? 'animate-spin' : ''"></ion-icon>
                            <span x-text="loading ? 'Menyimpan...' : 'Simpan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>



    {{-- ========================= --}}
    {{-- 🚪 LOGOUT --}}
    {{-- ========================= --}}
    <div class="mt-8 fade-in">
        <form method="POST" action="{{ route('siswa.logout') }}" onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button type="submit"
                class="w-full py-3 rounded-xl bg-red-500 text-white font-semibold text-sm shadow-lg hover:opacity-90 active:scale-95 transition flex items-center justify-center gap-2">
                <ion-icon name="log-out-outline" class="text-lg"></ion-icon>
                Keluar
            </button>
        </form>
    </div>

</x-siswa.layout>