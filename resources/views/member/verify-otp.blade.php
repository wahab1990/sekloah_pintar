@extends('layouts.front')

@section('content')
<div class="max-w-sm mx-auto text-center">
    <h1 class="text-2xl font-semibold">Verifikasi OTP</h1>
    <p class="text-sm text-gray-400 mt-1">
        Masukkan kode OTP yang dikirim ke WhatsApp Anda
    </p>

    <form method="POST" action="{{ route('member.register.verify.post') }}"
          class="mt-6 space-y-4">
        @csrf

        <input name="otp"
               inputmode="numeric"
               maxlength="6"
               autofocus
               placeholder="6 digit OTP"
               class="w-full text-center text-2xl tracking-widest
                      rounded-2xl bg-slate-950/40
                      border border-white/10
                      px-4 py-4">

        @error('otp')
            <div class="text-sm text-rose-400">{{ $message }}</div>
        @enderror

        <button
            class="w-full py-3 rounded-2xl
                   bg-primary text-white font-semibold">
            Verifikasi & Aktifkan
        </button>
    </form>
</div>
@endsection
