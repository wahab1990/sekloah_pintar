@php
  $brand = \Illuminate\Support\Facades\DB::table('company_settings')->first();
  $brandName = $brand->nama_brand ?? 'AutoPilot';
  $noWa = session('otp_no_wa');
@endphp
<!doctype html>
<html lang="id" class="h-full bg-slate-950">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verifikasi OTP · {{ $brandName }}</title>

  <meta name="theme-color" content="{{ $brand->warna_utama ?? '#2563eb' }}">
  <link rel="manifest" href="{{ asset('manifest.json') }}">

  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  {{-- Alpine CDN --}}
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="h-full text-slate-100">
<div class="min-h-full flex items-center justify-center px-4">

  <div class="w-full max-w-sm"
       x-data="otpKeypad()">

    {{-- HEADER --}}
    <div class="text-center mb-6">
      <div class="mx-auto w-14 h-14 rounded-3xl
                  bg-gradient-to-br from-indigo-500 via-sky-500 to-emerald-400
                  shadow-xl shadow-sky-500/20"></div>
      <h1 class="mt-4 text-xl font-semibold">Verifikasi OTP</h1>
      <p class="text-slate-400 text-sm mt-1">
        Kode dikirim ke WhatsApp<br>
        <span class="font-medium text-slate-200">{{ $noWa }}</span>
      </p>
    </div>

    {{-- ALERT --}}
    @if(session('error'))
      <div class="mb-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm">
        {{ session('error') }}
      </div>
    @endif

    {{-- OTP BOX --}}
    <form method="POST" action="{{ route('member.otp.verify') }}">
      @csrf
      <input type="hidden" name="no_wa" value="{{ $noWa }}">
      <input type="hidden" name="otp" :value="otp">

      <div class="flex justify-center gap-2 mb-6">
        <template x-for="i in 6">
          <div
            class="w-10 h-12 flex items-center justify-center
                   rounded-xl border border-white/10
                   bg-slate-950/40 text-lg font-semibold"
            x-text="otp[i-1] ? otp[i-1] : ''">
          </div>
        </template>
      </div>

      {{-- KEYPAD --}}
      <div class="grid grid-cols-3 gap-3">
        <template x-for="n in [1,2,3,4,5,6,7,8,9]">
          <button type="button"
                  @click="add(n)"
                  class="h-14 rounded-2xl bg-white/5 hover:bg-white/10
                         border border-white/10 text-lg font-semibold">
            <span x-text="n"></span>
          </button>
        </template>

        {{-- EMPTY --}}
        <div></div>

        {{-- 0 --}}
        <button type="button"
                @click="add(0)"
                class="h-14 rounded-2xl bg-white/5 hover:bg-white/10
                       border border-white/10 text-lg font-semibold">
          0
        </button>

        {{-- DELETE --}}
        <button type="button"
                @click="del()"
                class="h-14 rounded-2xl bg-rose-500/10 hover:bg-rose-500/20
                       border border-rose-500/30 text-lg">
          ⌫
        </button>
      </div>

      {{-- SUBMIT --}}
      <button type="submit"
              :disabled="otp.length < 6"
              class="mt-6 w-full py-3 rounded-2xl
                     bg-emerald-500 hover:bg-emerald-600
                     disabled:opacity-40
                     text-white font-semibold transition">
        Verifikasi & Masuk
      </button>
    </form>

    {{-- RESEND --}}
    <form method="POST" action="{{ route('member.otp.request') }}" class="mt-4 text-center">
      @csrf
      <input type="hidden" name="no_wa" value="{{ $noWa }}">
      <button class="text-sm text-sky-300 hover:underline">
        Kirim ulang OTP
      </button>
    </form>

  </div>
</div>

<script>
function otpKeypad() {
  return {
    otp: '',
    add(n) {
      if (this.otp.length < 6) this.otp += n;
    },
    del() {
      this.otp = this.otp.slice(0, -1);
    }
  }
}
</script>
</body>
</html>
