<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { margin:0; padding:0; background:#f8fafc;}
        .kartu-bg { width:340px; height:210px; position:relative; background:#fff; border-radius:8px; overflow:hidden; }
        .bg-img { position:absolute; top:0; left:0; width:100%; height:100%; z-index:1; }
        .content { position:relative; z-index:2; padding:16px;}
        .foto { width:70px; height:80px; border-radius:6px; object-fit:cover; border:2px solid #fff; }
        .nama { font-size:17px; font-weight:bold; margin-top:8px;}
        .nis { font-size:13px; margin-top:2px;}
        .kop { margin-bottom:8px;}
        .barcode, .qrcode { margin-top:16px;}
    </style>
</head>
<body>
    <div class="kartu-bg">
        @if($template->front_image)
            <img src="{{ asset('storage/'.$template->front_image) }}" class="bg-img">
        @endif
        <div class="content">
            @if($setting->kop_kartu)
                <div class="kop">
                    <img src="{{ asset('images/logo.png') }}" height="32" style="margin-bottom:4px;">
                    <div class="text-xs">SD/SMP/SMA NURUL BAYAN</div>
                </div>
            @endif

            <img src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('images/user.png') }}" class="foto"><br>
            <div class="nama">{{ strtoupper($siswa->nama) }}</div>
            <div class="nis">NIS: {{ $siswa->nis }}</div>

            @if($setting->qrcode)
                <div class="qrcode">
                    <img src="data:image/png;base64,{{ base64_encode(QrCode::format('png')->size(60)->generate($siswa->nis)) }}">
                </div>
            @endif
            @if($setting->barcode)
                <div class="barcode">
                    <!-- Gunakan generator barcode sesuai library kamu -->
                </div>
            @endif
        </div>
    </div>
    {{-- Bisa tambahkan kartu belakang sesuai $template->back_image --}}
</body>
</html>
