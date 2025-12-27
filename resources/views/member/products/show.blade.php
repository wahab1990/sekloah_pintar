@extends('member.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

  {{-- HEADER --}}
  <div>
    <h1 class="text-2xl font-bold">{{ $produk->nama }}</h1>
    <p class="text-slate-400 mt-1">{{ $produk->deskripsi_singkat }}</p>
  </div>

  {{-- INFO TEKNIS --}}
  <div class="grid grid-cols-2 gap-4 text-sm text-slate-400">
    @if($produk->stack)
      <div><span class="font-semibold text-white">Stack:</span> {{ $produk->stack }}</div>
    @endif
    @if($produk->versi_stack)
      <div><span class="font-semibold text-white">Versi:</span> {{ $produk->versi_stack }}</div>
    @endif
    <div>
      <span class="font-semibold text-white">Delivery:</span>
      {{ strtoupper($produk->delivery_type) }}
    </div>
  </div>

  {{-- DESKRIPSI --}}
  @if($produk->deskripsi)
    <div class="prose prose-invert max-w-none">
      {!! nl2br(e($produk->deskripsi)) !!}
    </div>
  @endif

  {{-- FITUR --}}
  @if($produk->fitur)
    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
      <h2 class="font-semibold mb-2">Fitur Utama</h2>
      <div class="text-sm text-slate-300 whitespace-pre-line">
        {{ $produk->fitur }}
      </div>
    </div>
  @endif

  {{-- PAKET LAYANAN (INTI SIATA) --}}
  <div class="space-y-4">
    <h2 class="text-lg font-semibold">Paket Layanan</h2>

    <form method="POST" action="{{ route('member.cart.add') }}">
      @csrf

      <div class="space-y-3">
        @foreach($produk->paket as $paket)
          <label class="block rounded-2xl border border-white/10
                        bg-white/5 hover:bg-white/10 transition p-4 cursor-pointer">
            <div class="flex items-start gap-3">
              <input type="radio"
                     name="produk_paket_id"
                     value="{{ $paket->id }}"
                     class="mt-1"
                     required>

              <div class="flex-1">
                <div class="flex justify-between items-center">
                  <div class="font-semibold">
                    {{ $paket->nama }}
                  </div>
                  <div class="font-bold text-blue-400">
                    Rp {{ number_format($paket->harga) }}
                    @if($paket->periode)
                      <span class="text-xs text-slate-400">
                        / {{ $paket->periode }}
                      </span>
                    @endif
                  </div>
                </div>

                <div class="text-xs text-slate-400 mt-1">
                  {{ ucfirst($paket->jenis) }}
                  @if($paket->masa_aktif)
                    • {{ $paket->masa_aktif }} hari
                  @endif
                </div>

                @if($paket->biaya_setup > 0)
                  <div class="text-xs text-yellow-400 mt-1">
                    Biaya setup: Rp {{ number_format($paket->biaya_setup) }}
                  </div>
                @endif

                @if($paket->deskripsi)
                  <div class="text-xs text-slate-300 mt-2">
                    {{ $paket->deskripsi }}
                  </div>
                @endif
              </div>
            </div>
          </label>
        @endforeach
      </div>

      {{-- ACTION --}}
      <div class="mt-6 flex gap-3">
        <button type="submit"
                class="px-6 py-2 rounded-2xl bg-blue-600
                       hover:bg-blue-700 text-white font-semibold">
          Tambah ke Keranjang
        </button>

        <a href="{{ route('member.products') }}"
           class="px-6 py-2 rounded-2xl border border-white/10
                  text-slate-300 hover:bg-white/5">
          Kembali
        </a>
      </div>
    </form>
  </div>

</div>
@endsection
