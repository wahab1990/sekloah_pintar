@extends('ppdb.layout')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-6">

    {{-- TITLE --}}
    <div class="text-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 tracking-tight">
            Edit Data Calon Siswa
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Perbarui data siswa dengan benar
        </p>
    </div>

    {{-- PREVIEW QR & FOTO --}}
    <div class="flex justify-center gap-6 mb-6">
        @if($siswa->qr_code)
        <img src="{{ asset('storage/'.$siswa->qr_code) }}"
            class="w-24 h-24 p-2 bg-white border border-gray-300 rounded-xl shadow">
        @endif

        @if($siswa->foto)
        <img src="{{ asset('storage/'.$siswa->foto) }}"
            class="w-24 h-24 object-cover rounded-xl shadow border border-gray-300">
        @endif
    </div>

    {{-- ERROR --}}
    @if ($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 text-sm p-3 rounded mb-2">
        @foreach ($errors->all() as $err)
        <div>• {{ $err }}</div>
        @endforeach
    </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('ppdb.siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data"
        class="bg-white shadow-lg rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        {{-- NAMA --}}
        <div>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                <ion-icon name="person-circle-outline" class="text-green-600 text-lg"></ion-icon>
                Nama Lengkap
            </label>
            <input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}"
                class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm"
                required>
        </div>
        {{-- NIK --}}
        <div>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                <ion-icon name="id-card-outline" class="text-green-600 text-lg"></ion-icon>
                Nomor Induk Kependudukan (NIK)
            </label>
            <input type="text" name="nik" value="{{ $siswa->nik }}"
                class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm"
                maxlength="16"
                placeholder="16 Digit NIK" required>
        </div>

        {{-- JK & TGL LAHIR --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Jenis Kelamin --}}
            <div class="relative">
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                    <ion-icon name="transgender-outline" class="text-green-600 text-lg"></ion-icon>
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                    class="no-arrow w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none
               text-sm cursor-pointer pr-10">
                    <option value="L" @selected($siswa->jenis_kelamin=='L')>Laki-laki</option>
                    <option value="P" @selected($siswa->jenis_kelamin=='P')>Perempuan</option>
                </select>

                <!-- Custom Dropdown Icon -->
                <ion-icon name="chevron-down-outline"
                    class="absolute right-3 bottom-3.5 text-gray-600 opacity-70 pointer-events-none">
                </ion-icon>
            </div>

            {{-- Tanggal Lahir --}}
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                    <ion-icon name="calendar-outline" class="text-green-600 text-lg"></ion-icon>
                    Tanggal Lahir
                </label>
                <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}"
                    class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm" required>
            </div>

        </div>

        {{-- TEMPAT LAHIR --}}
        <div>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                <ion-icon name="navigate-outline" class="text-green-600 text-lg"></ion-icon>
                Tempat Lahir
            </label>
            <input type="text" name="tempat_lahir" value="{{ $siswa->tempat_lahir }}"
                class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm" required>
        </div>

        {{-- ALAMAT --}}
        <div>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-1">
                <ion-icon name="home-outline" class="text-green-600 text-lg"></ion-icon>
                Alamat Lengkap
            </label>
            <input type="text" name="alamat" value="{{ $siswa->alamat }}"
                class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm" required>
        </div>
        
        {{-- DESA — KECAMATAN — KABUPATEN --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="sr-only">Desa</label>
                <input type="text" name="desa" placeholder="Desa" value="{{ $siswa->desa }}"
                    class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300 
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm">
            </div>

            <div>
                <label class="sr-only">Kecamatan</label>
                <input type="text" name="kecamatan" placeholder="Kecamatan" value="{{ $siswa->kecamatan }}"
                    class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300 
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm">
            </div>

            <div>
                <label class="sr-only">Kabupaten</label>
                <input type="text" name="kabupaten" placeholder="Kabupaten" value="{{ $siswa->kabupaten }}"
                    class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300 
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm">
            </div>

        </div>

        {{-- RT – RW – KODE POS --}}
        <div class="grid grid-cols-3 gap-3">
            @foreach ([
            'rt' => 'RT',
            'rw' => 'RW',
            'kode_pos' => 'Kode Pos'
            ] as $field => $placeholder)
            <div>
                <label class="sr-only">{{ $placeholder }}</label>
                <input type="text" name="{{ $field }}" placeholder="{{ $placeholder }}"
                    value="{{ $siswa->$field }}"
                    class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
        focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm">
            </div>
            @endforeach
        </div>
        <div>
            <label class="sr-only">Provinsi</label>
            <input type="text" name="provinsi" placeholder="Provinsi"
                value="{{ $siswa->provinsi }}"
                class="w-full p-3 rounded-xl bg-gray-50 border border-gray-300
focus:border-green-600 focus:ring-2 focus:ring-green-600 outline-none text-sm">
        </div>
        {{-- LEMBAGA TUJUAN --}}
        <div>
            <label class="text-sm font-semibold text-gray-700 mb-1 block">
                <span class="flex items-center gap-1">
                    <ion-icon name="school-outline" class="text-green-600 text-base"></ion-icon>
                    Lembaga Tujuan
                </span>
            </label>

            <div class="relative">
                <select name="lembaga_id" required
                    class="no-arrow w-full p-3 rounded-2xl text-sm bg-gray-50 border border-gray-300
                   focus:border-green-700 focus:ring-2 focus:ring-green-600 outline-none
                   cursor-pointer font-medium text-gray-700 transition-all pr-10">

                    @foreach ($lembagas as $l)
                    <option value="{{ $l->id }}" @selected($siswa->lembaga_id==$l->id)>
                        {{ strtoupper($l->nama) }}
                    </option>
                    @endforeach
                </select>

                <!-- Dropdown Icon -->
                <ion-icon name="chevron-down-outline"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-600 opacity-70 pointer-events-none">
                </ion-icon>
            </div>

            <p class="text-[10px] text-gray-500 mt-1">
                Pilih jenjang yang dituju siswa
            </p>
        </div>


        {{-- 📑 Upload Berkas --}}
        @foreach ([
        'foto' => ['label' => 'Foto Siswa', 'icon' => 'image-outline'],
        'scan_kk' => ['label' => 'Kartu Keluarga', 'icon' => 'people-outline'],
        'scan_akta' => ['label' => 'Akta Lahir', 'icon' => 'document-text-outline'],
        'scan_ijazah' => ['label' => 'Ijazah / Raport', 'icon' => 'school-outline'],
        'scan_kip' => ['label' => 'Kartu KIP', 'icon' => 'card-outline']
        ] as $field => $meta)

        <div class="p-4 border rounded-xl shadow-sm bg-gray-50 hover:bg-gray-100 transition-all">

            <label class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                <ion-icon name="{{ $meta['icon'] }}" class="text-green-600 text-lg"></ion-icon>
                {{ $meta['label'] }}
            </label>

            @if ($siswa->$field)
            <div class="flex items-center gap-2 mb-2">
                <ion-icon name="checkmark-circle-outline" class="text-green-600"></ion-icon>
                <a href="{{ asset('storage/'.$siswa->$field) }}" target="_blank"
                    class="text-blue-700 underline text-xs font-semibold">
                    Lihat File Lama
                </a>
            </div>
            @else
            <p class="text-[11px] text-gray-500 mb-2 flex gap-1">
                <ion-icon name="alert-circle-outline"></ion-icon>
                Belum ada file terupload
            </p>
            @endif

            <input type="file" name="{{ $field }}"
                class="w-full text-xs bg-white border border-gray-300 rounded-lg px-3 py-2
                  cursor-pointer shadow-sm focus:ring-2 focus:ring-green-600 focus:border-green-600
                  transition-all" />

            <p class="text-[10px] mt-1 text-gray-500">
                Format: JPG/PNG/PDF — Max 4MB
            </p>
        </div>

        @endforeach


        {{-- 💾 Submit --}}
        <button type="submit"
            class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:to-green-800
           text-white py-3 rounded-2xl font-bold text-sm shadow-lg hover:shadow-xl
           active:scale-95 transition-all flex items-center justify-center gap-2">
            <ion-icon name="save-outline"></ion-icon>
            Simpan Perubahan
        </button>


    </form>
    <style>
        select.no-arrow {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
    </style>

</div>

@endsection