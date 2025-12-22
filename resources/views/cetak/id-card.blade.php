<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0; }
        body {
            background: #ffffff;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 30px;
        }

        .foto {
            width: 80px;
            height: 95px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .nama {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .kelas {
            font-size: 11px;
            margin-bottom: 4px;
        }

        .barcode {
            display: block;
            margin: auto;
            margin-top: 6px;
        }

        .nis {
            font-size: 10px;
            margin-top: 2px;
        }
    </style>
</head>
<body>

<img src="data:image/jpeg;base64,{{ $foto }}" class="foto">

<div class="nama">{{ strtoupper($siswa->nama) }}</div>

<div class="kelas">
    {{ $siswa->kelas->nama_kelas ?? '-' }}
</div>

<img src="data:image/png;base64,{{ $qr }}" class="qr" width="90" height="90">
<div class="nis">NIS: {{ $siswa->nis }}</div>

</body>
</html>
