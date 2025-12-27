@extends('layouts.front')

@section('content')
<div class="max-w-md mx-auto py-20 px-6">

<div class="bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-6 text-center">Login Member</h1>

    {{-- LOGIN EMAIL --}}
    <form method="POST" action="/member/login/email" class="mb-6">
        @csrf
        <h2 class="font-semibold mb-2">Login Email</h2>
        <input name="email" class="w-full border p-3 rounded mb-2" placeholder="Email">
        <input name="password" type="password" class="w-full border p-3 rounded mb-3" placeholder="Password">
        <button class="w-full bg-brand text-white py-2 rounded">Login Email</button>
    </form>

    <hr class="my-6">

    {{-- LOGIN OTP --}}
    <form method="POST" action="/member/login/otp">
        @csrf
        <h2 class="font-semibold mb-2">Login OTP WhatsApp</h2>
        <input name="no_wa" class="w-full border p-3 rounded mb-3" placeholder="WhatsApp (62xxx)">
        <button class="w-full bg-green-600 text-white py-2 rounded">Kirim OTP</button>
    </form>

    @if(session('otp_sent'))
        <form method="POST" action="/member/login/otp/verify" class="mt-4">
            @csrf
            <input type="hidden" name="no_wa" value="{{ session('no_wa') }}">
            <input name="otp" class="w-full border p-3 rounded mb-3" placeholder="Masukkan OTP">
            <button class="w-full bg-brand text-white py-2 rounded">Verifikasi OTP</button>
        </form>
    @endif
</div>

</div>
@endsection
