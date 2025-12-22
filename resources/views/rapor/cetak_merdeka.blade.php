<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rapor {{ $siswa->nama }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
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

        /* ================= HEADER ================= */
        .kop {
            display: flex;
            align-items: center;
            justify-content: center;

            border-bottom: 2px solid {
                    {
                    $lembaga->warna_tema ?? '#1e40af'
                }
            }

            ;
            padding-bottom: 6px;
            margin-bottom: 15px;
        }

        .kop img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin-right: 10px;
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
            font-size: 14px;
            font-weight: normal;
        }

        /* ============ TABLE ============= */
        .table th,
        .table td {
            border: 1px solid #475569;
            padding: 6px 8px;
        }

        .table th {
            background-color: {
                    {
                    $lembaga->warna_tema ?? '#3b82f6'
                }
            }

            ;
            color: white;
            text-align: center;
        }

        .table td {
            vertical-align: top;
        }

        /* ========= SECTION TITLE ========= */
        .section-title {
            font-weight: bold;

            color: {
                    {
                    $lembaga->warna_tema ?? '#1e40af'
                }
            }

            ;
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 13px;
        }

        /* ========= FOOTER TANDA TANGAN ========= */
        .ttd {
            width: 100%;
            margin-top: 30px;
            text-align: center;
        }

        .ttd td {
            width: 50%;
            vertical-align: top;
        }

        .underline {
            border-bottom: 1px dotted #000;
            display: inline-block;
            width: 200px;
        }
    </style>
</head>

<body>
   

    <h3 style="text-align:center; text-decoration:underline; margin-bottom:0;">LAPORAN HASIL BELAJAR</h3>
    <p style="text-align:center; margin-top:2px;">Kurikulum Merdeka</p>

    <!-- ================= DATA SISWA ================= -->
    <table style="margin-top: 10px; width: 100%;">
        <tr>
            <td>Nama Peserta Didik</td>
            <td>: <b>{{ $siswa->nama }}</b></td>
            <td>Kelas</td>
            <td>: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>NISN</td>
            <td>: {{ $siswa->nisn ?? '-' }}</td>
            <td>Semester</td>
            <td>: {{ ucfirst($tahunAjaran->semester ?? '-') }}</td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>: {{ $tahunAjaran->nama ?? '-' }}</td>
            <td>Wali Kelas</td>
            <td>: {{ $waliKelas->nama ?? '-' }}</td>
        </tr>
    </table>

    <!-- ================= NILAI AKADEMIK ================= -->
    <div class="section-title" style="margin-top:20px;">A. Nilai Akademik</div>
    <table class="table">
        <thead style="background-color:#d9d9d9;">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:30%">Mata Pelajaran</th>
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
                <td colspan="4" style="text-align:center;">Belum ada data nilai</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 🟣 Deskripsi Kegiatan Ko-Kurikuler -->
    <div class="section-title" style="margin-top:20px;">B. Deskripsi Kegiatan Ko-Kurikuler</div>

    <table class="table">
        <thead style="background-color:#d9d9d9;">
            <tr>
                <th style="padding:6px 10px; text-align:center; font-size:13px; color:#374151;">
                    Deskripsi
                </th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($deskripsiKokurikuler?->deskripsi))
            <tr>
                <td style="text-align:center;">
                    {{ $deskripsiKokurikuler->deskripsi }}
                </td>
            </tr>
            @else
            <tr>
                <td style="text-align:center;">
                    Belum ada deskripsi kegiatan ko-kurikuler untuk siswa ini.
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    <!-- ================= EKSTRAKURIKULER ================= -->
    <div class="section-title" style="margin-top:20px;">C. Ekstrakurikuler</div>
    <table class="table">
        <thead style="background-color:#d9d9d9;">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:30%">Kegiatan</th>
                <th style="width:10%">Predikat</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilaiEkskul as $i => $n)
            <tr>
                <td style="text-align:center;">{{ $i + 1 }}</td>
                <td>{{ $n->ekskul->nama ?? '-' }}</td>
                <td style="text-align:center;">{{ $n->predikat ?? '-' }}</td>
                <td>{{ $n->deskripsi ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Belum ada kegiatan Ekstrakurikuler</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ================= ABSENSI ================= -->
    <!-- ================= ABSENSI & CATATAN BERDAMPINGAN ================= -->
    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
    <tr valign="top">
        <!-- 🟣 Kolom Kiri: Ketidakhadiran -->
        <td style="width:50%; padding-right:10px;">
            <div class="section-title">D. Ketidakhadiran</div>
            <table class="table" style="width:100%; border:1px solid #e5e7eb; border-collapse:collapse;">
                <thead style="background-color:#d9d9d9;">
                    <tr>
                        <th style="padding:6px; text-align:left;">Keterangan</th>
                        <th style="padding:6px; text-align:center;">Jumlah (Hari)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding:6px;">Sakit</td>
                        <td style="padding:6px; text-align:center;">{{ $absensi->sakit ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px;">Izin</td>
                        <td style="padding:6px; text-align:center;">{{ $absensi->izin ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px;">Tanpa Keterangan</td>
                        <td style="padding:6px; text-align:center;">{{ $absensi->alpa ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
        </td>

        <!-- 🟣 Kolom Kanan: Catatan Wali -->
        <td style="width:50%; padding-left:10px;">
            <div class="section-title">E. Catatan Wali Kelas</div>
            <table class="table" style="width:100%; border:1px solid #e5e7eb; border-collapse:collapse;">
                <thead style="background-color:#d9d9d9;">
                    <tr>
                        <th style="padding:6px; text-align:center;">Catatan Wali Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding:10px; text-align:justify; line-height:1.6; font-size:12px; vertical-align:top;">
                            {{ $catatan->catatan ?? 'Belum ada catatan dari wali kelas.' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</table>



    <!-- ================= TANDA TANGAN ================= -->
    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Sekolah<br><br><br>
                <b><u>{{ $lembaga->kepala ?? '-' }}</u></b><br>
                NIP. {{ $lembaga->nip_kepala ?? '-' }}
            </td>
            <td>
                Sumenep, {{ now()->translatedFormat('d F Y') }}<br>
                Wali Kelas<br><br><br>
                <b><u>{{ $waliKelas->nama ?? '-' }}</u></b><br>
                NIP. {{ $waliKelas->nip ?? '-' }}
            </td>
        </tr>
    </table>
</body>

</html>