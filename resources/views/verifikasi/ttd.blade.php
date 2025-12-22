<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanda Tangan Digital</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #eef2ff;
            font-family: "Inter", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #1f2937;
            text-align: center;
        }

        .card {
            background: #ffffff;
            width: 92%;
            max-width: 420px;
            padding: 28px 26px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        .check-circle {
            width: 70px;
            height: 70px;
            background: #2563eb20;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            margin-bottom: 16px;
        }

        .check-circle span {
            font-size: 38px;
            color: #2563eb;
            font-weight: bold;
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
            color:#1e3a8a;
        }

        .subtitle {
            font-size: 13px;
            color:#6b7280;
            margin-bottom: 20px;
        }

        .info-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13.5px;
            line-height: 1.55;
            text-align: center;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .label {
            display: block;
            font-weight: 600;
            color:#374151;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>

<div class="card">

    <!-- Icon -->
    <div class="check-circle">
        <span>✔</span>
    </div>

    <div class="title">Tanda Tangan Digital</div>

    <div class="subtitle">
        QR ini sah, resmi, dan terdaftar dalam sistem.
    </div>

    <div class="info-box">

        <div class="info-item">
            <span class="label">Nama Lembaga</span>
            {{ $lembaga->nama }}
        </div>

        <div class="info-item">
            <span class="label">Kepala Sekolah</span>
            {{ $lembaga->kepala }}
        </div>

        @if($lembaga->nip_kepala)
        <div class="info-item">
            <span class="label">NIP</span>
            {{ $lembaga->nip_kepala }}
        </div>
        @endif

    </div>

</div>

</body>
</html>
