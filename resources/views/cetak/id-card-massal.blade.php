<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    @foreach($siswas as $siswa)
    @php
    $fotoPath = $siswa->foto
    ? public_path('storage/' . $siswa->foto)
    : public_path('images/user.png');

    // Jika file tidak ditemukan → fallback PNG default
    if (!file_exists($fotoPath)) {
    $fotoPath = public_path('images/default-user.png');
    }

    $foto = base64_encode(file_get_contents($fotoPath));

    $qr = base64_encode(
    QrCode::format('png')
    ->size(140)
    ->margin(1)
    ->generate($siswa->nis)
    );
    @endphp

    @include('cetak.id-card', ['siswa' => $siswa, 'foto' => $foto, 'qr' => $qr])

    @if (!$loop->last)
    <div class="page-break"></div>
    @endif
    @endforeach
</body>

</html>