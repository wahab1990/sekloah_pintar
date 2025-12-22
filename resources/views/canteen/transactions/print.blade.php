<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi #{{ $trx->id }}</title>
    <style>
        body { font-family: monospace, sans-serif; font-size: 12px; width: 300px; margin: auto; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .right { text-align: right; }
    </style>
</head>
<body onload="window.print()">

    {{-- ===== HEADER ===== --}}
    <div class="center">
        @if($setting && $setting->logo)
            <img src="{{ asset('storage/'.$setting->logo) }}" alt="Logo" style="max-height:50px"><br>
        @endif
        <span class="bold">{{ $setting->nama_sekolah ?? 'KANTIN SEKOLAH' }}</span><br>
        {{ $setting->alamat ?? '' }} <br>
        Telp: {{ $setting->telepon ?? '-' }}
    </div>

    <div class="line"></div>

    {{-- ===== INFO TRANSAKSI ===== --}}
    <p>
        Nota   : #{{ $trx->id }} <br>
        Tanggal: {{ $trx->created_at->format('d/m/Y H:i') }} <br>
        Kasir  : {{ $trx->staff->nama_staf ?? '-' }} <br>
        Siswa  : {{ $trx->siswa->nama ?? '-' }} ({{ $trx->siswa->kelas ?? '-' }})
    </p>

    <div class="line"></div>

    {{-- ===== ITEM TRANSAKSI ===== --}}
    <table>
        @foreach($trx->items as $item)
        <tr>
            <td colspan="2" class="bold">{{ $item->product->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x Rp {{ number_format($item->price,0,',','.') }}</td>
            <td class="right">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    {{-- ===== TOTAL ===== --}}
    <table>
        <tr>
            <td class="bold">Total</td>
            <td class="right bold">Rp {{ number_format($trx->total,0,',','.') }}</td>
        </tr>
        <tr>
            <td>Sisa Saldo</td>
            <td class="right">Rp {{ number_format($trx->siswa->balance,0,',','.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    {{-- ===== FOOTER ===== --}}
    <div class="center">
        <p>🙏 Terima kasih atas pembelian Anda 🙏<br>
        ~ Selamat menikmati ~</p>
    </div>

</body>
</html>
