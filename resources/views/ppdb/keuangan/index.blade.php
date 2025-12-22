@extends('ppdb.layout')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 space-y-4">

    <h1 class="text-lg font-bold">
        Keuangan PPDB – {{ $ppdb->nama_lengkap }}
    </h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @foreach ($tagihans as $tagihan)
        @php $sisa = $tagihan->jumlah - $tagihan->dibayar; @endphp

        <div class="border rounded-lg p-4 bg-white space-y-2 text-sm">

            <div class="flex justify-between">
                <div>
                    <div class="font-semibold">{{ strtoupper($tagihan->jenis) }}</div>
                    <div class="text-xs text-gray-500">
                        Total: Rp {{ number_format($tagihan->jumlah,0,',','.') }}
                    </div>
                    <div class="text-xs text-gray-500">
                        Dibayar: Rp {{ number_format($tagihan->dibayar,0,',','.') }}
                    </div>
                    <div class="text-xs text-red-600">
                        Sisa: Rp {{ number_format($sisa,0,',','.') }}
                    </div>
                </div>

                <span class="text-xs px-2 py-1 rounded bg-slate-200">
                    {{ strtoupper($tagihan->status) }}
                </span>
            </div>

            @if ($tagihan->status !== 'lunas')
                <form method="POST" action="{{ route('ppdb.keuangan.bayar', $tagihan) }}">
                    @csrf
                    <input type="number" name="nominal"
                        class="w-full border rounded p-2 mb-2"
                        {{ $tagihan->tipe === 'bulanan' ? 'readonly value='.$sisa : '' }}>
                    <button class="w-full bg-emerald-600 text-white py-2 rounded">
                        Bayar
                    </button>
                </form>
            @endif

        </div>
    @endforeach

</div>
@endsection
