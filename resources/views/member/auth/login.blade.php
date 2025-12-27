@php
use Illuminate\Support\Facades\DB;

$brand = DB::table('company_settings')->first();

$brandName = $brand->nama_brand
?? ($brand->nama_perusahaan ?? 'AutoPilot');

// LOGO & FAVICON
$logo = (!empty($brand->logo) && file_exists(public_path('storage/'.$brand->logo)))
? asset('storage/'.$brand->logo)
: asset('images/logo-default.png');

$favicon = (!empty($brand->favicon) && file_exists(public_path('storage/'.$brand->favicon)))
? asset('storage/'.$brand->favicon)
: $logo;

$themeColor = $brand->warna_utama ?? '#2563eb';
@endphp
<!doctype html>
<html lang="id" class="h-full bg-slate-950">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · {{ $brandName }}</title>

  {{-- THEME / PWA --}}
    <meta name="theme-color" content="{{ $themeColor }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    {{-- FAVICON --}}
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">
<script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '{{ $themeColor }}',
                    }
                }
            }
        }
    </script>

    {{-- IONICONS --}}
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- ALPINE --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="h-full text-slate-100">
<div class="min-h-full flex items-center justify-center px-4 py-10">
  <div class="w-full max-w-md">

    {{-- HEADER --}}
    <div class="mb-6 text-center">

    {{-- ICON --}}
    <div
        class="relative mx-auto w-16 h-16 rounded-3xl
               bg-gradient-to-br from-indigo-500 via-sky-500 to-emerald-400
               flex items-center justify-center
               shadow-xl shadow-sky-500/30">

        {{-- ICON USER / LOGIN --}}
        <ion-icon name="shield-checkmark-outline" class="text-4xl text-white"></ion-icon>

        {{-- GLOW RING --}}
        <span
            class="absolute inset-0 rounded-3xl
                   ring-4 ring-sky-400/30
                   animate-pulse">
        </span>
    </div>

    {{-- TITLE --}}
    <h1 class="mt-5 text-2xl font-semibold tracking-tight">
        Member Login
    </h1>

    {{-- SUBTITLE --}}
    <p class="text-slate-400 text-sm mt-1">
        Login cepat, aman, dan terenkripsi.
    </p>

    {{-- BADGE --}}
    <div class="mt-3 flex justify-center gap-2 text-[11px]">
        <span class="px-3 py-1 rounded-full
                     bg-emerald-500/10 text-emerald-300
                     border border-emerald-500/20">
            OTP WhatsApp
        </span>
        <span class="px-3 py-1 rounded-full
                     bg-sky-500/10 text-sky-300
                     border border-sky-500/20">
            Email & Password
        </span>
    </div>

</div>


    {{-- ALERT --}}
    @if(session('success'))
      <div class="mb-4 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm">
        {{ session('error') }}
      </div>
    @endif

    {{-- CARD --}}
    <div x-data="{ tab: 'otp' }"
         class="rounded-3xl border border-white/10 bg-white/5 p-4">

      {{-- TAB --}}
      <div class="grid grid-cols-2 gap-2 mb-4">
        <button @click="tab='otp'"
                :class="tab==='otp' ? 'bg-white/10' : 'hover:bg-white/5'"
                class="py-2 rounded-2xl border border-white/10 text-sm">
          OTP WhatsApp
        </button>
        <button @click="tab='email'"
                :class="tab==='email' ? 'bg-white/10' : 'hover:bg-white/5'"
                class="py-2 rounded-2xl border border-white/10 text-sm">
          Email & Password
        </button>
      </div>

      {{-- OTP REQUEST (ONLY) --}}
      <div x-show="tab==='otp'" x-cloak>
        <form method="POST"
              action="{{ route('member.otp.request') }}"
              class="space-y-3">
          @csrf

          <label class="text-xs text-slate-400">Nomor WhatsApp</label>
          <input name="no_wa"
                 placeholder="08xxxx / 62xxxx"
                 required
                 class="w-full rounded-2xl bg-slate-950/40
                        border border-white/10 px-4 py-3
                        outline-none focus:ring-2 focus:ring-indigo-500">

          <button class="w-full py-3 rounded-2xl
                         bg-indigo-500 hover:bg-indigo-600
                         text-white font-semibold">
            Kirim OTP
          </button>
        </form>
      </div>

      {{-- EMAIL LOGIN --}}
      <div x-show="tab==='email'" x-cloak>
        <form method="POST"
              action="{{ route('member.login.email') }}"
              class="space-y-3">
          @csrf

          <label class="text-xs text-slate-400">Email</label>
          <input name="email" type="email"
                 value="{{ old('email') }}"
                 required
                 class="w-full rounded-2xl bg-slate-950/40
                        border border-white/10 px-4 py-3
                        outline-none focus:ring-2 focus:ring-indigo-500">

          <label class="text-xs text-slate-400">Password</label>
          <input name="password" type="password"
                 required
                 class="w-full rounded-2xl bg-slate-950/40
                        border border-white/10 px-4 py-3
                        outline-none focus:ring-2 focus:ring-indigo-500">

          <button class="w-full py-3 rounded-2xl
                         bg-indigo-500 hover:bg-indigo-600
                         text-white font-semibold">
            Login
          </button>
        </form>
      </div>

      <p class="text-xs text-slate-400 mt-4 text-center">
        Belum punya akun?
        <a href="{{ route('member.register') }}"
           class="text-sky-300 hover:underline">
          Daftar
        </a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
