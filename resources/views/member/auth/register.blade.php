@php
use Illuminate\Support\Facades\DB;

$brand = DB::table('company_settings')->first();

$brandName = $brand->nama_brand
?? ($brand->nama_perusahaan ?? 'AutoPilot');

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
  <title>Daftar Member - {{ $brandName }}</title>

  {{-- THEME / PWA --}}
  <meta name="theme-color" content="{{ $themeColor }}">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  {{-- FAVICON --}}
  <link rel="icon" type="image/png" href="{{ $favicon }}">
  <link rel="apple-touch-icon" href="{{ $favicon }}">

  {{-- TAILWIND --}}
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

  <div class="w-full max-w-md rounded-3xl
              border border-white/10
              bg-white/5 backdrop-blur
              p-6">

    {{-- BRAND --}}
    <div class="flex flex-col items-center text-center mb-5">
      <img src="{{ $logo }}"
           alt="{{ $brandName }}"
           class="h-12 mb-3">
      <h1 class="text-xl font-semibold">
        Buat Akun Member
      </h1>
      <p class="text-sm text-slate-400 mt-1">
        Akses invoice, pesanan, dan layanan aplikasi
      </p>
    </div>

    {{-- ERROR --}}
    @if(session('error'))
      <div class="mb-4 rounded-2xl
                  border border-rose-500/30
                  bg-rose-500/10
                  px-4 py-3 text-sm">
        {{ session('error') }}
      </div>
    @endif

    {{-- FORM --}}
    <form class="space-y-4"
          method="POST"
          action="{{ route('member.register.store') }}"
          autocomplete="off">
      @csrf

      {{-- NAMA --}}
      <div class="relative">
        <ion-icon name="person-outline"
                  class="absolute left-4 top-1/2 -translate-y-1/2
                         text-slate-400"></ion-icon>
        <input name="nama"
               required
               maxlength="100"
               placeholder="Nama lengkap"
               class="w-full pl-11 pr-4 py-3 rounded-2xl
                      bg-slate-950/40
                      border border-white/10
                      outline-none
                      focus:ring-2 focus:ring-primary">
      </div>

      {{-- EMAIL --}}
      <div class="relative">
        <ion-icon name="mail-outline"
                  class="absolute left-4 top-1/2 -translate-y-1/2
                         text-slate-400"></ion-icon>
        <input name="email"
               type="email"
               required
               autocomplete="email"
               placeholder="Email aktif"
               class="w-full pl-11 pr-4 py-3 rounded-2xl
                      bg-slate-950/40
                      border border-white/10
                      outline-none
                      focus:ring-2 focus:ring-primary">
      </div>

      {{-- NO WA --}}
      <div class="relative">
        <ion-icon name="logo-whatsapp"
                  class="absolute left-4 top-1/2 -translate-y-1/2
                         text-green-500"></ion-icon>
        <input name="no_wa"
               inputmode="numeric"
               pattern="[0-9]+"
               placeholder="Nomor WhatsApp (opsional)"
               class="w-full pl-11 pr-4 py-3 rounded-2xl
                      bg-slate-950/40
                      border border-white/10
                      outline-none
                      focus:ring-2 focus:ring-primary">
      </div>

      {{-- PASSWORD --}}
      <div class="relative">
        <ion-icon name="lock-closed-outline"
                  class="absolute left-4 top-1/2 -translate-y-1/2
                         text-slate-400"></ion-icon>
        <input name="password"
               type="password"
               required
               minlength="8"
               autocomplete="new-password"
               placeholder="Password (min. 8 karakter)"
               class="w-full pl-11 pr-4 py-3 rounded-2xl
                      bg-slate-950/40
                      border border-white/10
                      outline-none
                      focus:ring-2 focus:ring-primary">
      </div>

      {{-- CONFIRM --}}
      <div class="relative">
        <ion-icon name="shield-checkmark-outline"
                  class="absolute left-4 top-1/2 -translate-y-1/2
                         text-slate-400"></ion-icon>
        <input name="password_confirmation"
               type="password"
               required
               minlength="8"
               autocomplete="new-password"
               placeholder="Ulangi password"
               class="w-full pl-11 pr-4 py-3 rounded-2xl
                      bg-slate-950/40
                      border border-white/10
                      outline-none
                      focus:ring-2 focus:ring-primary">
      </div>

      {{-- CTA --}}
      <button
        class="w-full flex items-center justify-center gap-2
               py-3 rounded-2xl
               bg-gradient-to-r from-primary to-indigo-600
               text-white font-semibold
               transition hover:opacity-90 active:scale-95">
        <ion-icon name="person-add-outline"></ion-icon>
        Daftar & Masuk
      </button>

    </form>

    {{-- FOOTER --}}
    <p class="text-xs text-slate-400 mt-5 text-center">
      Sudah punya akun?
      <a href="{{ route('member.login') }}"
         class="text-sky-300 hover:underline">
        Login
      </a>
    </p>

  </div>
</div>
</body>
</html>
