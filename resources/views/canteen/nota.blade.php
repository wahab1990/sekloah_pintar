<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Kantin</title>
    <style>
        body { font-family: monospace; font-size: 12px; width: 80mm; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
    </style>
    @php
    $staff = auth('kantin')->user();
    $yayasan = \App\Models\Yayasan::first();
    $logo = ($yayasan && $yayasan->logo && file_exists(public_path('storage/'.$yayasan->logo)))
        ? asset('storage/' . $yayasan->logo)
        : null;
@endphp
</head>

<body onload="window.print(); setTimeout(() => window.location='{{ route('kantin.transaksi.index') }}', 800);">

    {{-- IDENTITAS SEKOLAH --}}
    <div class="center">
       
        <strong>{{ $yayasan->nama ?? 'Kantin Sekolah' }}</strong><br>
        {{ $staff->canteen->nama ?? 'Kantin Sekolah' }}<br>
        {{ $staff->canteen->lokasi }}<br>
        Telp: {{ $staff->canteen->telepon ?? '-' }}
    </div>

    <div class="line"></div>

    {{-- INFORMASI TRANSAKSI --}}
    <p>
        Nota #: {{ $trx->id }} <br>
        Tanggal: {{ $trx->created_at->format('d/m/Y H:i') }} <br>
        Kasir: {{ $staff->nama_staf ?? 'Staf Kantin' }} <br>
        Siswa: {{ $trx->siswa->nama }}
        ({{ $trx->siswa->kelas->nama_kelas ?? '-' }})
    </p>

    <div class="line"></div>

    {{-- ITEM PEMBELIAN --}}
    <table>
        @foreach($trx->items as $item)
            <tr>
                <td colspan="2">{{ $item->product->name }}</td>
            </tr>
            <tr>
                <td>{{ $item->quantity }} x {{ number_format($item->price,0,',','.') }}</td>
                <td style="text-align:right">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    {{-- TOTAL --}}
    <table>
        <tr>
            <td><strong>Total</strong></td>
            <td style="text-align:right"><strong>Rp {{ number_format($trx->total,0,',','.') }}</strong></td>
        </tr>
        <tr>
            <td>Sisa Saldo</td>
            <td style="text-align:right">Rp {{ number_format($trx->siswa->saldo_tabungan ?? 0,0,',','.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center">
        Terima kasih<br>
        Selamat menikmati!
    </div>

</body>
</html>
