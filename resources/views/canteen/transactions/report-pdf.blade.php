<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>
        Laporan Transaksi - 
        {{ \Carbon\Carbon::parse($month.'-01')->translatedFormat('F Y') }}
    </title>

    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            max-height: 60px;
            margin-bottom: 6px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .summary-table td {
            border: none !important;
            padding: 4px;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- HEADER LEMBAGA --}}
    <div class="header">
        @if($yayasan && $yayasan->logo && file_exists(public_path('storage/'.$yayasan->logo)))
            <img src="{{ public_path('storage/'.$yayasan->logo) }}" alt="Logo">
        @endif

        <div style="font-size: 15px; font-weight:bold;">
            {{ $yayasan->nama ?? 'Kantin Sekolah' }}
        </div>

        <div style="font-size: 12px;">
            {{ $yayasan->alamat ?? '-' }} <br>
            Telp: {{ $yayasan->telepon ?? '-' }} | Email: {{ $yayasan->email ?? '-' }}
        </div>
    </div>

    <hr>

    {{-- JUDUL LAPORAN --}}
    <div class="title">
        LAPORAN TRANSAKSI BULAN  
        {{ \Carbon\Carbon::parse($month.'-01')->translatedFormat('F Y') }}
    </div>

    {{-- RINGKASAN --}}
    <table class="summary-table" style="margin-top:10px;">
        <tr>
            <td><strong>Total Transaksi</strong></td>
            <td>:</td>
            <td>{{ $transactions->count() }} transaksi</td>
        </tr>

        <tr>
            <td><strong>Total Pendapatan</strong></td>
            <td>:</td>
            <td><strong>Rp {{ number_format($total,0,',','.') }}</strong></td>
        </tr>        
    </table>

    {{-- TABEL TRANSAKSI DETAIL --}}
    <table>
    <thead>
        <tr>
            <th style="width: 110px;">Tanggal</th>
            <th style="width: 60px;">Kode</th>
            <th style="width: 120px;">Nama Siswa</th>
            <th style="width: 80px;">Kantin</th>
            <th style="width: 90px;">Kasir</th>
            <th style="width: 100px;">Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach($transactions as $trx)
        <tr>
            <td>
                {{ $trx->created_at->format('d/m/Y H:i') }}
            </td>

            <td>
                {{ $trx->id ?? '-' }}
            </td>

            <td>
                {{ $trx->siswa->nama ?? '-' }}
            </td>

            <td>
                {{ $trx->canteen->nama ?? '-' }}
            </td>

            <td>
                {{ $trx->staff->nama_staf ?? '-' }}
            </td>

            <td class="right">
                Rp {{ number_format($trx->total,0,',','.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


    {{-- FOOTER TTD --}}
    <div style="margin-top: 40px; width: 100%; text-align:center;">
        <div style="float: right; text-align:center;">
            <p>{{ $yayasan->nama ?? 'Kantin Sekolah' }}, {{ now()->format('d M Y') }}</p>
            <br><br><br>
            <strong>________________________</strong><br>
            <span style="font-size: 12px;">Kasir / Penanggung Jawab</span>
        </div>
    </div>

</body>
</html>
