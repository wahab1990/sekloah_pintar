<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapor SMP - {{ $siswa->nama }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        .kop { text-align: center; border-bottom: 2px solid #000; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        .footer { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        @if($setting->kop_surat)
            <img src="{{ public_path('storage/'.$setting->kop_surat) }}" width="100%" alt="kop">
        @else
            <h2>{{ strtoupper($setting->nama_sekolah) }}</h2>
            <p>{{ $setting->alamat }}</p>
        @endif
        <h3>RAPOR SMP<br>{{ $tahun->nama }} ({{ $tahun->semester }})</h3>
    </div>

    <p><strong>Nama:</strong> {{ $siswa->nama }} <br>
       <strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Pengetahuan</th>
                <th>Keterampilan</th>
                <th>Deskripsi Pengetahuan</th>
                <th>Deskripsi Keterampilan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilai as $i => $n)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>
                <td>{{ $n->pengetahuan }}</td>
                <td>{{ $n->keterampilan }}</td>
                <td>{{ $n->deskripsi_pengetahuan }}</td>
                <td>{{ $n->deskripsi_keterampilan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>{{ $setting->nama_kepala }}<br>
        <small>NIP: {{ $setting->nip_kepala }}</small></p>
        @if($setting->ttd_kepala)
            <img src="{{ public_path('storage/'.$setting->ttd_kepala) }}" width="100" alt="ttd">
        @endif
    </div>
</body>
</html>
