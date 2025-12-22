@php
    use App\Models\Setting;
    $setting = $setting ?? Setting::first();
    $theme = $setting->warna_tema ?? '#16a34a';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Bukti Pendaftaran</title>

<style>
    @page { size: A4; margin: 20mm; }

    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f3f4f6;
        color: #111827;
    }

    .card {
        background: white;
        max-width: 800px;
        margin: auto;
        padding: 24px 32px;
        border-radius: 16px;
        border: 2px solid {{ $theme }};
        box-shadow: 0 4px 18px rgba(0,0,0,.08);
    }

    .head {
        text-align: center;
        margin-bottom: 20px;
    }

    .head img {
        height: 85px;
        margin-bottom: 6px;
        border-radius: 8px;
    }

    .main-title {
        font-size: 22px;
        font-weight: 800;
        color: {{ $theme }};
        text-transform: uppercase;
    }

    .sub-title {
        font-size: 15px;
        opacity: .8;
    }

    .divider {
        height: 2px;
        background: {{ $theme }};
        margin: 14px auto 20px auto;
        width: 100%;
    }

    table {
        width: 100%;
        margin-top: 10px;
        font-size: 14px;
        border-collapse: collapse;
    }

    table td {
        padding: 6px 4px;
    }

    .label { font-weight: 600; width: 160px; }

    .qr {
        text-align: right;
        vertical-align: top;
    }

    .qr img {
        width: 135px;
        border: 2px solid {{ $theme }};
        border-radius: 12px;
        padding: 6px;
        background: white;
    }

    .footer {
        margin-top: 28px;
        text-align: center;
        font-size: 13px;
        opacity: .7;
    }

    /* Button Print */
    .print-btn {
        margin: 25px auto 0 auto;
        padding: 12px 28px;
        background: {{ $theme }};
        border: none;
        color: white;
        border-radius: 12px;
        font-size: 15px;
        cursor: pointer;
        display: block;
    }

    @media print {
        .print-btn { display: none; }
        body { background: white; }
    }
</style>
</head>

<body>

<div class="card">

    <div class="head">
        @if($setting && $setting->logo)
            <img src="{{ asset('storage/'.$setting->logo) }}">
        @endif
        <div class="main-title">Bukti Pendaftaran Santri Baru</div>
        <div class="sub-title">{{ $setting->nama_pesantren }}</div>
        <div class="sub-title">{{ $setting->alamat }}</div>
        <div class="divider"></div>
    </div>

    <table>
        <tr>
            <td class="label">Nomor Pendaftaran</td>
            <td>: <strong>{{ $pendaftar->kode_pendaftaran }}</strong></td>
            <td rowspan="6" class="qr">
                @if($pendaftar->qr_code)
                    <img src="{{ asset('storage/'.$pendaftar->qr_code) }}">
                @endif
            </td>
        </tr>

        <tr><td class="label">Nama Lengkap</td><td>: {{ $pendaftar->nama_lengkap }}</td></tr>
        <tr><td class="label">TTL</td><td>: {{ $pendaftar->tempat_lahir }} / {{ $pendaftar->tanggal_lahir }}</td></tr>
        <tr><td class="label">Jenis Kelamin</td><td>: {{ $pendaftar->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td></tr>
        <tr><td class="label">Lembaga Tujuan</td><td>: {{ $pendaftar->lembaga->nama ?? '-' }}</td></tr>
        <tr><td class="label">No. HP</td><td>: {{ $pendaftar->no_hp }}</td></tr>
    </table>

    <div class="footer">
        Simpan bukti ini. Panitia akan menghubungi Anda melalui WhatsApp
        untuk informasi tahapan berikutnya. <br><br>
        <em>Terima kasih telah mendaftar.</em>
    </div>

</div>

<button class="print-btn" onclick="window.print()">🖨 CETAK / DOWNLOAD PDF</button>

</body>
</html>
