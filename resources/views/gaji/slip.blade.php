<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
</head>

<body style="
    margin:25px; 
    font-family:'Trebuchet MS','Helvetica Neue',sans-serif; 
    font-size:12px; 
    color:#1f1f1f; 
    line-height:1.55;
">

    <!-- HEADER -->
    <div style="text-align:center; margin-bottom:6px;">
        <h1 style="
            margin:0; 
            font-size:18px; 
            font-weight:700; 
            color:{{ $lembaga->warna_tema ?? '#1d4ed8' }};
        ">
            {{ $lembaga->nama }}
        </h1>

        <p style="margin:0; font-size:10px; opacity:.7;">
            Kepala Sekolah : {{ $lembaga->kepala ?? '' }}
        </p>
    </div>

    <div style="text-align:center; margin:8px 0 4px 0; font-size:14px; font-weight:bold;">
        SLIP GAJI PEGAWAI
    </div>

    <!-- LINE -->
    <div style="border-bottom:1px solid #cfcfcf; margin:14px 0;"></div>

    <!-- INFORMASI PEGAWAI -->
    <table style="width:100%; margin-bottom:8px; line-height:1.7;">
        <tr>
            <td style="width:110px; font-weight:600; color:#444;">Nama Pegawai</td>
            <td>: {{ $guru->nama }}</td>

            <td style="width:110px; font-weight:600; color:#444;">Periode</td>
            <td>: {{ $gaji->periode }}</td>
        </tr>

        <tr>
            <td style="font-weight:600; color:#444;">Jabatan</td>
            <td>: {{ $guru->jabatan ?? '-' }}</td>

            <td style="font-weight:600; color:#444;">Tanggal</td>
            <td>: {{ $gaji->tanggal_gajian ? date('d M Y', strtotime($gaji->tanggal_gajian)) : '-' }}</td>
        </tr>

        <tr>
            <td style="font-weight:600; color:#444;">Tugas</td>
            <td>: {{ ucwords(str_replace('_',' ', $guru->jenis_tugas)) }}</td>

            <td style="font-weight:600; color:#444;">Telepon</td>
            <td>: {{ $guru->telepon ?? '-' }}</td>
        </tr>
    </table>

    <!-- LINE -->
    <div style="border-bottom:1px solid #cfcfcf; margin:14px 0;"></div>

    <!-- TABEL KOMPONEN (CLEAN MODE) -->
    <table style="width:100%; border-collapse:collapse; margin-top:6px; font-size:11px;">

        <!-- HEADER -->
        <tr>
            <th style="
            text-align:left; 
            font-size:11px; 
            font-weight:700; 
            padding:2px 0 4px 0;
            color:#222;
            border-bottom:1px solid #e5e5e5;
        ">
                Komponen
            </th>

            <th style="
            text-align:right; 
            font-size:11px; 
            font-weight:700; 
            padding:2px 0 4px 0;
            color:#222;
            border-bottom:1px solid #e5e5e5;
        ">
                Nominal
            </th>
        </tr>

        <!-- LIST DATA -->
        @foreach ($gaji->details as $row)
        <tr>
            <td style="
            padding:3px 0; 
            font-size:11px;
            color:#333;
        ">
                <span style="font-weight:600;">{{ strtoupper($row->tipe) }}</span>
                — {{ $row->nama_komponen }}
            </td>

            <td style="
            padding:3px 0; 
            font-size:11px; 
            text-align:right; 
            color:#333;
        ">
                {{ $row->is_plus ? '+' : '-' }}
                Rp {{ number_format($row->nominal, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </table>


    <!-- TOTAL GAJI (PREMIUM CENTERED) -->
    <div style="
    margin-top:18px; 
    padding:14px 10px; 
    background:#f8fafc; 
    border:1px solid #d9e2ec; 
    border-radius:8px;
    text-align:center;
">

        <div style="
        font-size:12px; 
        font-weight:600; 
        color:#374151;
        letter-spacing:0.2px;
    ">
            Total Gaji Bersih
        </div>

        <div style="
        font-size:20px; 
        font-weight:800; 
        margin-top:5px; 
        color:#111827;
        letter-spacing:0.3px;
    ">
            Rp {{ number_format($gaji->total_gaji_bersih, 0, ',', '.') }}
        </div>
    </div>


    <!-- QR VERIFIKASI & QR TTD (SEJAJAR) -->
    <table style="width:100%; margin-top:20px; font-size:10px;">
        <tr>

            <!-- QR Verifikasi Slip -->
            <td style="vertical-align:top; text-align:left; width:50%;">
                <strong>Verifikasi Slip:</strong><br>
                <img
                    src="data:image/png;base64,{{ base64_encode(
                    QrCode::format('png')->size(85)->generate(
                        route('gaji.slip.verifikasi', $gaji->id)
                    )
                ) }}"
                    width="80"
                    style="margin-top:3px;">
            </td>

            <!-- QR Tanda Tangan Digital -->
            <td style="vertical-align:top; text-align:center; width:50%;">
                {{ $lembaga->nama }}, {{ now()->translatedFormat('d F Y') }}<br>

                <strong>Tanda Tangan Digital:</strong><br>
                <img
                    src="data:image/png;base64,{{ base64_encode(
                    QrCode::format('png')->size(95)->generate(
                        route('gaji.ttd.verifikasi', $lembaga->id)
                    )
                ) }}"
                    width="90"
                    style="margin-top:3px;">
                <p style="margin:2px 0 0 0; font-weight:600; font-size:12px; line-height:1.2;">
    {{ $lembaga->kepala }}
</p>

@if($lembaga->nip_kepala)
<p style="margin:0; font-size:10px; line-height:1.1;">
    NIP: {{ $lembaga->nip_kepala }}
</p>
@endif

            </td>

        </tr>
    </table>




</body>

</html>