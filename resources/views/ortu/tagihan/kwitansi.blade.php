<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 25px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 12px; }
        .header .title { font-size: 20px; font-weight: 700; letter-spacing: .5px; }
        .sub { font-size: 11px; color:#666; }
        .divider { border-top: 1px solid #bbb; margin: 14px 0; }
        table { width:100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
        .bold { font-weight: 600; }
        .right { text-align: right; }
        .total-box {
            margin-top: 8px;
            padding: 8px;
            border: 1px dashed #888;
            border-radius: 6px;
        }
        .footer {
            text-align:center; 
            font-size: 11px; 
            margin-top: 24px; 
            color:#777;
        }
        .qr {
            margin-top: 18px;
            text-align: center;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <div class="title">K W I T A N S I</div>
    <div class="sub">Bukti Pembayaran Resmi</div>
</div>

{{-- DATA SEKOLAH --}}
<div style="text-align:center; font-size:12px; margin-bottom:10px;">
    <strong>{{ $yayasan->nama }}</strong><br>
    {{ $yayasan->alamat }}<br>
    Telp: {{ $yayasan->telepon }}
</div>

<div class="divider"></div>

{{-- DATA SISWA --}}
<table>
    <tr><td class="bold">Nama Siswa</td> <td>: {{ $siswa->nama }}</td></tr>
    <tr><td class="bold">Kelas</td> <td>: {{ $siswa->kelas->nama_kelas ?? '-' }}</td></tr>
    <tr><td class="bold">Jenis Tagihan</td> <td>: {{ $tagihan->jenisTagihan->nama_jenis ?? $tagihan->jenis }}</td></tr>
    <tr><td class="bold">Tanggal Pembayaran</td> <td>: {{ $pembayaran->tanggal_bayar->translatedFormat('d M Y • H:i') }}</td></tr>
    <tr><td class="bold">Kode Pembayaran</td> <td>: {{ $pembayaran->bukti ?? '-' }}</td></tr>
</table>

<div class="divider"></div>

{{-- DETAIL PEMBAYARAN --}}
<table>
    <tr>
        <td>Jumlah Dibayar</td>
        <td class="right">Rp {{ number_format($pembayaran->jumlah,0,',','.') }}</td>
    </tr>
    <tr>
        <td>Biaya Admin</td>
        <td class="right">Rp {{ number_format($pembayaran->fee,0,',','.') }}</td>
    </tr>
</table>

<div class="total-box">
    <table>
        <tr>
            <td class="bold">Total</td>
            <td class="right bold">Rp {{ number_format($pembayaran->total_bayar,0,',','.') }}</td>
        </tr>
    </table>
</div>

{{-- QR / BARCODE --}}
@if($pembayaran->bukti)
<div class="qr">
    {!! QrCode::size(90)->generate($pembayaran->bukti) !!}
    <div style="font-size:10px; color:#777;">Kode Referensi</div>
</div>
@endif

{{-- FOOTER --}}
<div class="footer">
    Terima kasih telah melakukan pembayaran.<br>
    <i>Bukti ini sah tanpa tanda tangan.</i>
</div>

</body>
</html>
