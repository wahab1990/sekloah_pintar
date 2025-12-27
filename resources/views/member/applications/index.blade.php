@extends('member.layouts.app')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-semibold">
            Status Pendaftaran Aplikasi
        </h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Pantau status aplikasi yang Anda daftarkan. Semua pendaftaran diverifikasi admin.
        </p>
    </div>

    {{-- EMPTY --}}
    @if($applications->isEmpty())
        <div class="rounded-2xl border border-dashed
                    border-gray-300 dark:border-white/10
                    p-8 text-center">
            <p class="text-gray-500 dark:text-gray-400">
                Anda belum mendaftarkan aplikasi.
            </p>           
           <a href="{{ route('member.products') }}"
   class="inline-block mt-4 px-6 py-3 rounded-xl
          bg-gradient-to-r from-indigo-600 to-purple-600
          text-white font-semibold hover:opacity-90 transition">
    Daftarkan Aplikasi
</a>

        </div>
    @else

    {{-- LIST --}}
    <div class="grid gap-4">

        @foreach($applications as $app)
            <div class="rounded-3xl p-6
                        bg-white dark:bg-white/5
                        border border-gray-200 dark:border-white/10">

                <div class="flex flex-col md:flex-row
                            md:items-center md:justify-between gap-4">

                    {{-- INFO --}}
                    <div>
                        <h3 class="text-lg font-semibold">
                            {{ $app->nama_instansi }}
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Produk: {{ $app->produk->nama ?? '-' }}
                        </p>

                        <div class="flex flex-wrap gap-2 mt-3 text-xs">

                            {{-- MODEL --}}
                            <span class="px-3 py-1 rounded-full
                                {{ $app->model_layanan === 'saas'
                                    ? 'bg-sky-500/10 text-sky-600'
                                    : 'bg-indigo-500/10 text-indigo-600' }}">
                                {{ strtoupper($app->model_layanan) }}
                            </span>

                            {{-- DOMAIN --}}
                            @if($app->domain)
                                <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-slate-900">
                                    {{ $app->domain }}
                                </span>
                            @endif

                            @if($app->subdomain)
                                <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-slate-900">
                                    {{ $app->subdomain }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="text-right">
                        @php
                            $statusColor = match($app->status) {
                                'pending'  => 'bg-yellow-500/10 text-yellow-600',
                                'aktif'    => 'bg-emerald-500/10 text-emerald-600',
                                'ditolak'  => 'bg-red-500/10 text-red-600',
                                default    => 'bg-gray-500/10 text-gray-600',
                            };
                        @endphp

                        <span class="inline-block px-4 py-2 rounded-full
                                     text-sm font-semibold {{ $statusColor }}">
                            {{ strtoupper($app->status) }}
                        </span>

                        @if($app->catatan_admin)
                            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400 max-w-xs">
                                Catatan Admin: {{ $app->catatan_admin }}
                            </p>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach

    </div>
    @endif

</div>

@endsection
