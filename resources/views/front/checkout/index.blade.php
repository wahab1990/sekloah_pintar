@extends('layouts.front')

@section('content')
<section class="max-w-5xl mx-auto px-6 py-20">

    <h1 class="text-2xl md:text-3xl font-bold mb-10">
        Ringkasan Checkout
    </h1>

    <div class="grid md:grid-cols-3 gap-8">

        {{-- ================= RINGKASAN ================= --}}
        <div class="md:col-span-2 space-y-6">

            {{-- PRODUK --}}
            <div class="rounded-2xl border p-6 bg-white dark:bg-white/5">
                <h2 class="font-semibold text-lg mb-2">
                    {{ $produk->nama }}
                </h2>

                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $produk->deskripsi_singkat }}
                </p>

                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <span class="px-3 py-1 rounded-full bg-brand/10 text-brand">
                        {{ $produk->labelModel($model) }}
                    </span>

                    @if($produk->stack)
                        <span class="px-3 py-1 rounded-full bg-secondary/10 text-secondary">
                            {{ $produk->stack }} {{ $produk->versi_stack }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- DETAIL PEMBELIAN --}}
            <div class="rounded-2xl border p-6 bg-white dark:bg-white/5">
                <h3 class="font-semibold mb-4">
                    Detail Pembelian
                </h3>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Harga {{ $produk->labelModel($model) }}</span>
                        <span>Rp {{ number_format($harga,0,',','.') }}</span>
                    </div>

                    @if(in_array($model, ['subdomain','domain_kami']) && $produk->biaya_setup)
                        <div class="flex justify-between">
                            <span>Biaya Setup</span>
                            <span>Rp {{ number_format($produk->biaya_setup,0,',','.') }}</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ================= TOTAL ================= --}}
        <div class="rounded-2xl border p-6 bg-white dark:bg-white/5 h-fit">
            <h3 class="font-semibold mb-4">
                Total Pembayaran
            </h3>

            <div class="text-3xl font-extrabold text-brand mb-4">
                Rp {{ number_format($harga,0,',','.') }}
            </div>

            <p class="text-xs text-gray-500 mb-6">
                Dengan melanjutkan, Anda menyetujui syarat dan ketentuan yang berlaku.
            </p>

            <form action="{{ route('checkout.process', $produk->id) }}" method="POST">
                @csrf
                <input type="hidden" name="model" value="{{ $model }}">

                <button type="submit"
                        class="w-full py-4 rounded-xl bg-brand text-white font-semibold hover:opacity-90 transition">
                    Lanjut ke Pembayaran
                </button>
            </form>

            <a href="{{ url()->previous() }}"
               class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-700">
                ← Kembali
            </a>
        </div>

    </div>
</section>
@endsection
