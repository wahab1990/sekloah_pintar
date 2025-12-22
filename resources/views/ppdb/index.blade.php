<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online {{ $yayasan->nama ?? 'Sekolah' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <!-- HERO -->
    <section class="bg-gradient text-white py-14 shadow-lg rounded-b-3xl">
        <div class="container mx-auto px-6 text-center">

            <h1 class="text-3xl font-extrabold tracking-wide drop-shadow-md">
                PPDB Online
            </h1>

            <p class="mt-2 text-lg opacity-90">
                Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}
            </p>

            <p class="text-sm mt-1 opacity-80">
                {{ $yayasan->nama ?? 'Yayasan Sekolah' }}
            </p>

            <div class="mt-6 flex flex-col gap-3 justify-center lg:flex-row">
                <a href="{{ route('ppdb.register') }}"
                    class="bg-white text-green-700 font-semibold px-6 py-3 rounded-full shadow-md hover:scale-110 transition-all">
                    <ion-icon name="person-add-outline"></ion-icon>
                    Daftar Akun Wali
                </a>
                <a href="{{ route('ppdb.login') }}"
                    class="bg-green-800 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-green-900 transition-all">
                    <ion-icon name="log-in-outline"></ion-icon>
                    Login Wali
                </a>
            </div>
        </div>
    </section>

    <!-- INFO TAHAPAN -->
    <section class="mt-10 px-6 max-w-5xl mx-auto">
        <h2 class="text-xl font-bold text-gray-800 text-center mb-6">
            Tahapan Pendaftaran
        </h2>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <ion-icon name="create-outline" class="text-green-600 text-4xl mb-3"></ion-icon>
                <h3 class="font-semibold">Daftar Akun Wali</h3>
                <p class="text-sm text-gray-600">Isi data wali & verifikasi via WhatsApp</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <ion-icon name="document-text-outline" class="text-green-600 text-4xl mb-3"></ion-icon>
                <h3 class="font-semibold">Isi Data Calon Siswa</h3>
                <p class="text-sm text-gray-600">Upload dokumen & lengkapi informasi</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <ion-icon name="checkmark-circle-outline" class="text-green-600 text-4xl mb-3"></ion-icon>
                <h3 class="font-semibold">Seleksi & Hasil</h3>
                <p class="text-sm text-gray-600">Pantau status secara real-time</p>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="mt-12 pb-10 text-center">
        @if($yayasan?->telepon)
        <p class="text-gray-800 text-lg">
            Butuh bantuan? Hubungi Admin PPDB:
        </p>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $yayasan?->telepon) }}"
           target="_blank"
           class="mt-2 inline-block bg-green-700 hover:bg-green-800 text-white py-2 px-5 rounded-lg shadow">
            <ion-icon name="logo-whatsapp"></ion-icon> WhatsApp Admin
        </a>
        @endif
    </section>

</body>
</html>
