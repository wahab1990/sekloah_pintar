<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Nilai Mapel</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
        }

        h1, h2, h3, h4, h5, h6 { margin: 0; padding: 0; }

        /* ======== KOP SURAT ======== */
        .kop {
            text-align: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .kop img {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 6px;
        }

        .kop h2 {
            font-size: 18px;
            color: #1e3a8a;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.6px;
            margin-bottom: 2px;
        }

        .kop h3 {
            font-size: 13px;
            color: #334155;
            font-weight: normal;
            margin-bottom: 2px;
        }

        .kop p {
            font-size: 11px;
            color: #475569;
            margin: 0;
        }

        /* ======== INFO ======== */
        .info {
            margin-bottom: 10px;
            font-size: 12px;
            line-height: 1.4;
        }

        .info p { margin: 2px 0; }

        /* ======== TABEL ======== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
        }

        th {
            background-color: #e0e7ff;
            color: #1e3a8a;
            font-weight: 700;
            text-align: center;
            font-size: 12px;
        }

        tr:nth-child(even) { background-color: #f9fafb; }
        td { vertical-align: top; }

        .nilai { text-align: center; font-weight: 600; }
        .predikat { text-align: center; font-weight: 600; }
        .deskripsi { font-size: 11px; color: #374151; }

        th:nth-child(1) { width: 4%; }
        th:nth-child(2) { width: 18%; }
        th:nth-child(3) { width: 18%; }
        th:nth-child(4) { width: 6%; }
        th:nth-child(5) { width: 8%; }
        th:nth-child(6) { width: 30%; }
        th:nth-child(7) { width: 10%; }
        th:nth-child(8) { width: 6%; }

        /* ======== FOOTER / TTD ======== */
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 11px;
            color: #475569;
        }

        .ttd {
            margin-top: 40px;
            width: 100%;
            text-align: right;
        }

        .ttd .jabatan {
            margin-right: 50px;
            font-size: 12px;
        }

        .ttd .nama {
            margin-right: 50px;
            margin-top: 60px;
            font-weight: bold;
            font-size: 12px;
            text-decoration: underline;
        }

        .empty {
            color: #9ca3af;
            font-style: italic;
            text-align: center;
        }
    </style>
</head>
<body>

    @php
        use App\Models\Yayasan;
        if (!isset($yayasan)) {
            $yayasan = Yayasan::first();
        }

        $logoPath = public_path('images/logo.png');
        if ($yayasan && $yayasan->logo && file_exists(public_path('storage/' . $yayasan->logo))) {
            $logoPath = public_path('storage/' . $yayasan->logo);
        }

        $yayasanNama    = strtoupper($yayasan->nama ?? 'YAYASAN NURUL BAYAN');
        $yayasanAlamat  = $yayasan->alamat ?? 'Alamat yayasan belum diatur';
        $yayasanTelepon = $yayasan->telepon ? 'Telp. ' . $yayasan->telepon : '';
    @endphp

    <!-- ===== HEADER TENGAH ===== -->
    <div class="kop">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" alt="Logo Yayasan">
        <h2>{{ $yayasanNama }}</h2>
        @if($yayasanTelepon)
            <h3>{{ $yayasanTelepon }}</h3>
        @endif
        <p>{{ $yayasanAlamat }}</p>
    </div>

    <!-- ===== INFORMASI LAPORAN ===== -->
    <div class="info">
        <p><b>Tahun Ajaran:</b> {{ $tahunAjaran->nama ?? '-' }}</p>
        <p><b>Semester:</b> {{ ucfirst($tahunAjaran->semester ?? '-') }}</p>
        <p><b>Tanggal Cetak:</b> {{ now()->translatedFormat('d F Y, H:i') }}</p>
    </div>

    <!-- ===== TABEL NILAI ===== -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Mata Pelajaran</th>
                <th>Nilai</th>
                <th>Predikat</th>
                <th>Deskripsi</th>
                <th>Tahun Ajaran</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $n)
                <tr>
                    <td class="nilai">{{ $i + 1 }}</td>
                    <td>{{ $n->siswa->nama ?? '-' }}</td>
                    <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>
                    <td class="nilai">{{ $n->pengetahuan ?? $n->nilai ?? '-' }}</td>
                    <td class="predikat">{{ $n->predikat_pengetahuan ?? $n->predikat ?? '-' }}</td>
                    <td class="deskripsi">{{ $n->deskripsi_pengetahuan ?? $n->deskripsi ?? '-' }}</td>
                    <td class="nilai">{{ $n->tahunAjaran->nama ?? '-' }}</td>
                    <td class="nilai">{{ ucfirst($n->tahunAjaran->semester ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Tidak ada data nilai tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ===== FOOTER / TTD ===== -->
    <div class="ttd">
        <div class="jabatan">Mengetahui,<br>Kepala Yayasan</div>
        <div class="nama">{{ $yayasan->kepala_yayasan ?? '................................' }}</div>
    </div>

    <div class="footer">
        <p><i>Dicetak otomatis melalui sistem e-Rapor — {{ date('Y') }}</i></p>
    </div>

</body>
</html>
