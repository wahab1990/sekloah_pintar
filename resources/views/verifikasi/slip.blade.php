<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Slip Gaji</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #eef2f7;
            font-family: "Inter", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #1f2937;
        }

        .card {
            background: #ffffff;
            width: 92%;
            max-width: 430px;
            padding: 28px 26px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
        }

        .check-circle {
            width: 70px;
            height: 70px;
            background: #10b98120;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            margin-bottom: 14px;
        }

        .check-circle span {
            font-size: 38px;
            color: #10b981;
            font-weight: bold;
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #111827;
        }

        .subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 18px;
        }

        .info-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 18px;
            text-align: left;
            font-size: 13.5px;
        }

        .info-item {
            margin-bottom: 8px;
        }

        .info-item span {
            font-weight: 600;
            color: #374151;
        }
    </style>
</head>
<body>

<div class="card">

    <!-- Icon -->
    <div class="check-circle">
        <span>✔</span>
    </div>

    <!-- Title -->
    <div class="title">Slip Gaji Terverifikasi</div>
    <div class="subtitle">Slip gaji ini asli, resmi, dan terdaftar dalam sistem.</div>

    <!-- Info -->
   <div class="info-box" style="
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 14px 18px;
    font-size: 13.5px;
    text-align: center;
    line-height: 1.55;
">

    <div class="info-item" style="margin-bottom:8px;">
        <span style="font-weight:600; color:#374151;">Nama Pegawai:</span><br>
        {{ $gaji->guru->nama }}
    </div>

    <div class="info-item" style="margin-bottom:8px;">
        <span style="font-weight:600; color:#374151;">Periode:</span><br>
        {{ $gaji->periode }}
    </div>

    <div class="info-item" style="margin-bottom:8px;">
        <span style="font-weight:600; color:#374151;">Total Gaji:</span><br>
        Rp {{ number_format($gaji->total_gaji_bersih, 0, ',', '.') }}
    </div>

    @if($gaji->tanggal_gajian)
    <div class="info-item" style="margin-bottom:0;">
        <span style="font-weight:600; color:#374151;">Tanggal Dikeluarkan:</span><br>
        {{ date('d M Y', strtotime($gaji->tanggal_gajian)) }}
    </div>
    @endif

</div>


</div>

</body>
</html>
