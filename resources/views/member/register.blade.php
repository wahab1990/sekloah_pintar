@extends('layouts.front')

@section('content')
<div class="max-w-md mx-auto px-6 py-20">
    <form method="POST" class="bg-white p-6 rounded-xl shadow">
        @csrf
        <h1 class="text-xl font-bold mb-4">Daftar Pelanggan</h1>

        <input name="nama" placeholder="Nama" class="w-full border p-3 rounded mb-3">
        <input name="email" placeholder="Email (opsional)" class="w-full border p-3 rounded mb-3">
        <input name="no_wa" placeholder="WhatsApp (62xxx)" class="w-full border p-3 rounded mb-4">

        <button class="w-full bg-brand text-white py-3 rounded font-semibold">
            Lanjut
        </button>
    </form>
</div>
@endsection
