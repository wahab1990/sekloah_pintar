<!DOCTYPE html>
<html lang="id">

<body style="margin:0;padding:3px 8px 8px 8px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#111;">

    {{-- LOGO --}}
    @if($yayasan?->logo)
    <div style="text-align:center; width:100%; margin-top:0; padding-top:0;">
        <img src="{{ public_path('storage/'.$yayasan->logo) }}"
            style="width:60px;display:block;margin:2px auto 0 auto;">
    </div>
    @endif

    {{-- TITLE --}}
    <div style="text-align:center;font-size:15px;font-weight:bold;
            text-transform:uppercase;margin-bottom:2px;">
        Kartu PPDB {{ strtoupper($yayasan->nama ?? '') }}
    </div>

    {{-- ALAMAT --}}
    @if($yayasan?->alamat)
    <div style="text-align:center;font-size:11px;margin-bottom:6px;line-height:1.3;">
        {{ $yayasan->alamat }}
    </div>
    @endif


    {{-- GARIS --}}
    <div style="height:2px;background:#0f5132;margin:6px 0 10px;"></div>

    {{-- LAYOUT --}}
    <table width="100%" cellspacing="0" cellpadding="0">
        <tr>

            {{-- FOTO + QR --}}
            <td width="30%" align="center" valign="top">

                {{-- FOTO --}}
                @if($siswa->foto)
                <img src="{{ public_path('storage/'.$siswa->foto) }}"
                    style="width:65px;height:85px;border:2px solid #0f5132;
                               border-radius:4px;object-fit:cover;margin-bottom:8px;">
                @else
                <div style="width:65px;height:85px;border:1px dashed #777;
                                border-radius:4px;font-size:8px;color:#555;
                                display:flex;align-items:center;justify-content:center;
                                text-align:center;margin:0 auto 8px;">
                    FOTO<br>BELUM ADA
                </div>
                @endif

                {{-- QR --}}
                @if($siswa->qr_code && file_exists(public_path('storage/'.$siswa->qr_code)))
                <img src="{{ public_path('storage/'.$siswa->qr_code) }}"
                    style="width:65px;height:65px;object-fit:contain;margin-top:3px;">
                @endif
            </td>

            {{-- DATA SISWA --}}
            <td width="70%" valign="top" style="padding-left:13px;font-size:13px;">

                <table width="100%" style="line-height:1.65;border-collapse:collapse;">
                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">No. Pendaftaran</td>
                        <td style="padding-bottom:4px;">: {{ $siswa->kode_pendaftaran }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">Nama Lengkap</td>
                        <td style="padding-bottom:4px;">: {{ $siswa->nama_lengkap }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">Jenis Kelamin</td>
                        <td style="padding-bottom:4px;">:
                            @if($siswa->jenis_kelamin == 'L')
                            Laki-Laki
                            @elseif($siswa->jenis_kelamin == 'P')
                            Perempuan
                            @else
                            {{ $siswa->jenis_kelamin }}
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">Lembaga</td>
                        <td style="padding-bottom:4px;">: {{ $siswa->lembaga->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">Wali</td>
                        <td style="padding-bottom:4px;">: {{ $siswa->wali->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;width:130px;padding-bottom:4px;">No. WA</td>
                        <td style="padding-bottom:4px;">: {{ $siswa->wali->no_hp ?? '-' }}</td>
                    </tr>
                </table>

            </td>

        </tr>
    </table>

</body>

</html>