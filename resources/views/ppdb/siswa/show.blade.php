@extends('ppdb.layout')

@section('content')
<div class="bg-gray-100 min-h-screen px-4 py-6 sm:px-6">

    {{-- SUCCESS ALERT --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-700 p-3 rounded mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-gray-800 flex gap-2 items-center">
                <ion-icon name="person-circle-outline"></ion-icon>
                Detail Pendaftaran
            </h1>
            <p class="text-sm text-gray-500">PPDB Sekolah Nurul Bayan</p>
        </div>
        <a href="{{ route('ppdb.dashboard') }}"
           class="flex items-center gap-1 bg-green-700 text-white px-3 py-2 sm:px-4 sm:py-2 text-xs rounded-lg shadow hover:bg-green-800 transition">
            <ion-icon name="chevron-back-outline"></ion-icon> Kembali
        </a>
    </div>

    {{-- PROFILE CARD --}}
    <div class="bg-white shadow-xl rounded-2xl p-6 sm:p-8 mb-6">

        <div class="flex flex-col sm:flex-row items-center gap-6 mb-6">

            {{-- FOTO --}}
            <div class="flex flex-col items-center">
                @if ($siswa->foto)
                    <img src="{{ asset('storage/'.$siswa->foto) }}"
                         class="w-28 h-28 rounded-xl object-cover shadow">
                @else
                    <div class="w-28 h-28 bg-gray-300 rounded-xl flex items-center justify-center text-gray-500 text-xs">
                        No Photo
                    </div>
                @endif
                <p class="text-xs text-gray-400 mt-1">Foto Siswa</p>
            </div>

            {{-- QR CODE --}}
            <div class="flex flex-col items-center">
                @if ($siswa->qr_code)
                    <img src="{{ asset('storage/'.$siswa->qr_code) }}"
                         class="w-28 h-28 border rounded-lg shadow bg-white p-1">
                @endif
                <p class="text-xs text-gray-400 mt-1">Kode Pendaftaran</p>
            </div>

            {{-- STUDENT INFO --}}
            <div class="text-center sm:text-left space-y-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $siswa->nama_lengkap }}</h2>
                <p class="text-xs font-medium text-gray-500 tracking-wide">
                    {{ $siswa->kode_pendaftaran }}
                </p>

                <span class="inline-block mt-2 px-3 py-1 rounded text-xs font-bold
                    @if($siswa->status=='menunggu') bg-yellow-500 text-white
                    @elseif($siswa->status=='diterima') bg-green-600 text-white
                    @else bg-red-600 text-white @endif">
                    {{ strtoupper($siswa->status) }}
                </span>
            </div>
        </div>

        <hr class="my-5">

        {{-- BIO --}}
        <h3 class="font-semibold text-gray-700 text-sm mb-3 flex items-center gap-2">
            <ion-icon name="information-circle-outline"></ion-icon> Biodata Siswa
        </h3>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Nama Lengkap</span>
                <span class="text-gray-800 font-medium">{{ $siswa->nama_lengkap }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">NIK</span>
                <span class="text-gray-800 font-medium">{{ $siswa->nik }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Tempat, Tgl Lahir</span>
                <span class="text-gray-800 font-medium">
    {{ $siswa->tempat_lahir }},
    {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}
</span>

            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Jenis Kelamin</span>
                <span class="text-gray-800 font-medium">
                    {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Alamat</span>
                <span class="text-gray-800 font-medium">{{ $siswa->alamat }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Lembaga Tujuan</span>
                <span class="text-gray-800 font-medium">{{ $siswa->lembaga?->nama }}</span>
            </div>
        </div>

        <hr class="my-6">

        {{-- DOCUMENTS --}}
        <h3 class="font-semibold text-gray-700 text-sm mb-3 flex items-center gap-2">
            <ion-icon name="document-text-outline"></ion-icon> Dokumen Diupload
        </h3>

        <div class="space-y-2">
            @php
                $docs = [
                    'foto' => 'Foto',
                    'scan_kk' => 'Kartu Keluarga',
                    'scan_akta' => 'Akta Lahir',
                    'scan_ijazah' => 'Ijazah / Rapor',
                    'scan_kip' => 'Kartu KIP'
                ];
            @endphp

            @foreach($docs as $field => $label)
                @if($siswa->$field)
                    <a href="{{ asset('storage/'.$siswa->$field) }}" target="_blank"
                        class="flex items-center gap-2 text-blue-600 text-sm hover:underline">
                        <ion-icon name="cloud-download-outline"></ion-icon>
                        {{ $label }}
                    </a>
                @endif
            @endforeach
        </div>

        {{-- ACTION BUTTON --}}
        @if ($siswa->status === 'proses_verifikasi')
            <div class="mt-6 text-right">
                <a href="{{ route('ppdb.siswa.edit', $siswa->id) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm shadow">
                    <ion-icon name="create-outline"></ion-icon> Edit Data
                </a>
            </div>
        @endif

    </div>
@include('ppdb.components.status-navigation', ['siswa' => $siswa])

</div>
@endsection
