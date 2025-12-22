<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor {{ $siswa->nama }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        .header { text-align: center; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="header">
        @if($setting?->kop_surat)
            <img src="{{ public_path('storage/' . $setting->kop_surat) }}" style="width:100%;max-height:120px">
        @else
            <h3>{{ $siswa->lembaga->nama }}</h3>
        @endif
        <div class="title">LAPORAN HASIL BELAJAR (RAPOR)</div>
        <p>Tahun Ajaran: {{ $setting?->tahun_ajaran?->nama ?? '-' }}</p>
    </div>
<div class="header">
    <div class="title">RAPOR {{ strtoupper($jenis) }}</div>
    <p>Lembaga: {{ $siswa->lembaga->nama }}</p>
    <p>Tahun Ajaran: {{ $setting?->tahun_ajaran?->nama ?? '-' }}</p>
</div>

    <p><b>Nama:</b> {{ $siswa->nama }}<br>
    <b>Kelas:</b> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Pengetahuan</th>
                <th>Keterampilan</th>
                <th>Predikat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilai as $i => $n)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>
                <td>{{ $n->pengetahuan }}</td>
                <td>{{ $n->keterampilan }}</td>
                <td>{{ $n->predikat }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <table style="border:none">
        <tr>
            <td style="border:none; width:70%"></td>
            <td style="border:none; text-align:center;">
                <p>{{ $siswa->lembaga->nama }}, {{ date('d F Y') }}</p>
                <p>Kepala Sekolah,</p><br><br>
                @if($setting?->ttd_kepala)
                    <img src="{{ public_path('storage/' . $setting->ttd_kepala) }}" style="height:60px">
                @endif
                <p><b>{{ $setting?->nama_kepala ?? '-' }}</b><br>
                NIP. {{ $setting?->nip_kepala ?? '-' }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
