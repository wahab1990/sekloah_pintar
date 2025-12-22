<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rapor Madin - {{ $siswa->nama }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            line-height: 1.5;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        /* ========== HEADER ========== */
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;

            border-bottom: 2px solid {
                    {
                    $lembaga->warna_tema ?? '#16a34a'
                }
            }

            ;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        .kop img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin-right: 12px;
        }

        .kop .text {
            text-align: center;
        }

        .kop .text h2 {
            font-size: 18px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .kop .text h3 {
            font-size: 13px;
            font-weight: normal;
            color: #374151;
        }

        /* ========== SECTION TITLE ========== */
        .section-title {
            font-weight: bold;

            color: {
                    {
                    $lembaga->warna_tema ?? '#16a34a'
                }
            }

            ;
            margin-top: 18px;
            margin-bottom: 6px;
            font-size: 13px;

            border-left: 4px solid {
                    {
                    $lembaga->warna_tema ?? '#16a34a'
                }
            }

            ;
            padding-left: 6px;
        }

        /* ========== TABLE STYLE ========== */
        .table th,
        .table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
        }

        .table th {
            background-color: {
                    {
                    $lembaga->warna_tema ?? '#16a34a'
                }
            }

            ;
            color: white;
            text-align: center;
            font-weight: 600;
        }

        .table td {
            vertical-align: top;
        }

        .italic {
            font-style: italic;
            color: #6b7280;
        }

        /* ========== FOOTER (TTD) ========== */
        .ttd {
            width: 100%;
            margin-top: 35px;
            text-align: center;
        }

        .ttd td {
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>

<body>

    <h3 style="text-align:center; text-decoration:underline; margin-bottom:0;">LAPORAN HASIL BELAJAR SANTRI</h3>
    <p style="text-align:center; margin-top:2px;">Madrasah Diniyah</p>

    <!-- ========== DATA SANTRI ========== -->
    <table style="margin-top: 15px;">
        <tr>
            <td>Nama Siswa</td>
            <td>: <b>{{ $siswa->nama }}</b></td>
            <td>Kelas</td>
            <td>: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>: {{ $siswa->nis ?? '-' }}</td>
            <td>Semester</td>
            <td>: {{ ($tahunAjaran?->semester ?? 1) == 1 ? 'Ganjil' : 'Genap' }}</td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>: {{ $tahunAjaran->nama ?? '-' }}</td>
            <td>Wali Kelas / Ustadz</td>
            <td>: {{ $waliKelas->nama ?? '-' }}</td>
        </tr>
    </table>

    <!-- ========== A. PELAJARAN DINIYAH ========== -->
    <div class="section-title">A. Pelajaran Diniyah</div>
    <table class="table">
        <thead style="background-color:#d9d9d9;">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:35%">Mata Pelajaran</th>
                <th style="width:10%">Nilai</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilaiMapel as $i => $n)
            <tr>
                <td style="text-align:center;">{{ $i + 1 }}</td>
                <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>
                <td style="text-align:center;">{{ $n->nilai ?? '-' }}</td>
                <td>{{ $n->deskripsi ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="italic" style="text-align:center;">
                    Belum ada nilai pelajaran diniyah
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ========== B. AKHLAK & KEPRIBADIAN ========== -->
    <div class="section-title">B. Akhlak & Kepribadian</div>

@php
    $keprib = isset($nilaiKepribadian) && $nilaiKepribadian instanceof \Illuminate\Support\Collection
        ? $nilaiKepribadian
        : collect();
@endphp

<table class="table">
    <thead style="background-color:#d9d9d9;">
        <tr>
            <th style="width:5%">No</th>
            <th style="width:35%">Aspek</th>
            <th style="width:10%">Predikat</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($keprib as $i => $n)
            <tr>
                <td style="text-align:center;">{{ $i + 1 }}</td>
                <td>{{ $n->aspek ?? '-' }}</td>
                <td style="text-align:center;">{{ $n->predikat ?? '-' }}</td>
                <td>{{ $n->deskripsi ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="italic" style="text-align:center;">
                    Belum ada penilaian akhlak & kepribadian
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

    <!-- ========== C. ABSENSI DAN D. CATATAN ========== -->
    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr valign="top">
            <td style="width:50%; padding-right:10px;">
                <div class="section-title">C. Ketidakhadiran</div>
                <table class="table">
                    <thead style="background-color:#d9d9d9;">
                        <tr>
                            <th style="text-align:left;">Keterangan</th>
                            <th style="text-align:center;">Jumlah (Hari)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sakit</td>
                            <td style="text-align:center;">{{ $absensi->sakit ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td>Izin</td>
                            <td style="text-align:center;">{{ $absensi->izin ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td>Tanpa Keterangan</td>
                            <td style="text-align:center;">{{ $absensi->alpa ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
            <td style="width:50%; padding-left:10px;">
                <div class="section-title">D. Catatan Wali / Ustadz</div>
                <table class="table">
                    <thead style="background-color:#d9d9d9;">
                        <tr>
                            <th style="text-align:center;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding:10px; text-align:justify; line-height:1.6;">
                                {{ $catatan->catatan ?? 'Belum ada catatan dari wali kelas.' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <!-- ========== TANDA TANGAN ========== -->
    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Madrasah<br><br><br><br>
                <b><u>{{ $lembaga->kepala ?? '-' }}</u></b><br>
                NIP. {{ $lembaga->nip_kepala ?? '-' }}
            </td>
            <td>
                Sumenep, {{ now()->translatedFormat('d F Y') }}<br>
                Wali Kelas / Ustadz<br><br><br><br>
                <b><u>{{ $waliKelas->nama ?? '-' }}</u></b><br>
                NIP. {{ $waliKelas->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>

</html>