<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Gagal</title>
    <style>
        body {
            font-family: "Inter", sans-serif;
            background:#fee2e2;
            padding:25px;
            text-align:center;
        }
        .card {
            max-width:420px;
            background:white;
            padding:25px;
            margin:auto;
            border-radius:10px;
            color:#b91c1c;
            box-shadow:0 3px 10px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

<div class="card">
    <h2>❌ {{ $title }}</h2>
    <p>{{ $message }}</p>
</div>

</body>
</html>
