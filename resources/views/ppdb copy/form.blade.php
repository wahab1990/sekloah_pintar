@php
use App\Models\Setting;
$setting = Setting::first();
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB Online • {{ $setting->nama }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        :root {
            --theme: {{$setting->warna_tema ?? '#4ade80'}};
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: start;
            padding: 3rem 1.5rem;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(120deg, var(--theme), #0d1a16 65%);
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient soft glow */
        body::before,
        body::after {
            content: "";
            position: absolute;
            width: 650px;
            height: 650px;
            background: radial-gradient(circle, var(--theme) 0%, transparent 70%);
            opacity: 0.18;
            filter: blur(90px);
        }

        body::before {
            top: -200px;
            left: -200px;
        }

        body::after {
            bottom: -200px;
            right: -200px;
        }

        .card {
            width: 100%;
            max-width: 880px;
            padding: 3.2rem 2.8rem;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(22px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, .35);
            animation: fadeIn .6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .title {
            text-align: center;
            font-weight: 800;
            font-size: 2.3rem;
            color: #ffffff;
        }

        .subtitle {
            text-align: center;
            color: #e8f3eb;
            margin-top: .4rem;
        }

        .section-label {
            font-weight: 700;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: .5rem;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap ion-icon {
            position: absolute;
            left: 14px;
            top: 11px;
            font-size: 21px;
            color: #6b7280;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px 12px 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.7);
            color: #1f2937;
            font-weight: 500;
            transition: .25s;
        }

        .form-control:focus {
            border-color: var(--theme);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.4);
            outline: none;
        }

        textarea.form-control {
            padding-left: 48px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            background: #facc15;
            color: #1f1f1f;
            font-weight: 700;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .25s;
        }

        .submit-btn:hover {
            transform: translateY(-2px) scale(1.025);
            background: #ffdb4d;
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="mb-10 text-center">
            <div class="w-20 h-20 mx-auto rounded-3xl flex items-center justify-center bg-white/35 backdrop-blur-md shadow-lg">
                <ion-icon name="school-outline" class="text-5xl" style="color:var(--theme)"></ion-icon>
            </div>
            <h1 class="title">PPDB Online</h1>
            <p class="subtitle">{{ $setting->nama }} • Tahun {{ date('Y') }}/{{ date('Y')+1 }}</p>
        </div>

        @if(session('success'))
        <div class="p-3 mb-6 bg-green-200 text-green-800 rounded-lg text-center font-medium">
            ✅ {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data" class="space-y-9">
            @csrf

            <!-- DATA SANTRI -->
            <div class="section-label"><ion-icon name="person-circle-outline"></ion-icon>Data Calon Santri</div>

            <div class="grid md:grid-cols-2 gap-6">

                @php
                $fields = [
                ['icon'=>'person-outline','name'=>'nama_lengkap','label'=>'Nama Lengkap *','placeholder'=>'Masukkan nama lengkap','required'=>true],
                ['icon'=>'card-outline','name'=>'nik','label'=>'NIK','placeholder'=>'Masukkan NIK'],
                ['icon'=>'key-outline','name'=>'nisn','label'=>'NISN','placeholder'=>'Masukkan NISN'],
                ['icon'=>'location-outline','name'=>'tempat_lahir','label'=>'Tempat Lahir','placeholder'=>'Masukkan tempat lahir'],
                ];
                @endphp

                @foreach($fields as $f)
                <div>
                    <label class="text-white font-semibold text-sm mb-1 block">{{ $f['label'] }}</label>
                    <div class="input-wrap">
                        <ion-icon name="{{ $f['icon'] }}"></ion-icon>
                        <input name="{{ $f['name'] }}" placeholder="{{ $f['placeholder'] }}" @if(!empty($f['required'])) required @endif class="form-control">
                    </div>
                </div>
                @endforeach

                <div>
                    <label class="text-white font-semibold text-sm mb-1 block">Tanggal Lahir</label>
                    <div class="input-wrap">
                        <ion-icon name="calendar-outline"></ion-icon>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                </div>

                <div>
                    <label class="text-white font-semibold text-sm mb-1 block">Jenis Kelamin *</label>
                    <div class="input-wrap">
                        <ion-icon name="male-female-outline"></ion-icon>
                        <select name="jenis_kelamin" required class="form-control">
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>




                <div class="md:col-span-2">
                    <label class="text-white font-semibold text-sm mb-1 block">Alamat Lengkap</label>
                    <div class="input-wrap">
                        <ion-icon name="home-outline"></ion-icon>
                        <textarea name="alamat" rows="3" placeholder="Tulis alamat lengkap" class="form-control"></textarea>
                    </div>
                </div>
            </div>

            <!-- DATA ORANG TUA -->
            <div class="section-label"><ion-icon name="people-outline"></ion-icon>Data Orang Tua</div>

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Nama Ayah -->
                <div>
                    <label class="text-white font-semibold text-sm mb-1 block">Nama Ayah</label>
                    <div class="input-wrap">
                        <ion-icon name="man-outline"></ion-icon>
                        <input
                            name="nama_ayah"
                            placeholder="Tulis nama ayah"
                            class="form-control">
                    </div>
                </div>

                <!-- Nama Ibu -->
                <div>
                    <label class="text-white font-semibold text-sm mb-1 block">Nama Ibu</label>
                    <div class="input-wrap">
                        <ion-icon name="woman-outline"></ion-icon>
                        <input
                            name="nama_ibu"
                            placeholder="Tulis nama ibu"
                            class="form-control">
                    </div>
                </div>

                <!-- Nomor WA -->
                <div class="md:col-span-2">
                    <label class="text-white font-semibold text-sm mb-1 block">No. HP / WhatsApp *</label>
                    <div class="input-wrap">
                        <ion-icon name="call-outline"></ion-icon>
                        <input
                            name="no_hp"
                            required
                            placeholder="Contoh: 081234567890"
                            class="form-control">
                    </div>
                    <p class="text-white/80 text-xs mt-1 pl-1">
                        Pastikan nomor aktif dan terhubung ke WhatsApp.
                    </p>
                </div>

            </div>


            

            <!-- DROPDOWN iOS -->
            <div x-data="{ open: false, selectedName: '', selectedValue: '' }">
                <label class="text-white font-semibold text-sm mb-1 block">Lembaga Tujuan *</label>

                <!-- Display Field -->
                <div @click="open = true" class="input-wrap cursor-pointer">
                    <ion-icon name="school-outline"></ion-icon>
                    <input type="text" x-model="selectedName"
                        placeholder="Pilih Lembaga Tujuan"
                        class="form-control cursor-pointer" readonly>
                    <ion-icon name="chevron-down-outline" class="absolute right-3 top-3 text-gray-600 text-xl"></ion-icon>
                </div>

                <input type="hidden" name="lembaga_id" x-model="selectedValue">

                <!-- Dim Background -->
                <div x-show="open"
                    x-transition.opacity
                    class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40"
                    @click="open=false"></div>

                <!-- Bottom Sheet -->
                <div x-show="open"
                    x-transition:enter="transform transition-all duration-400 ease-out"
                    x-transition:enter-start="translate-y-full"
                    x-transition:enter-end="translate-y-0"
                    x-transition:leave="transform transition-all duration-300 ease-in"
                    x-transition:leave-start="translate-y-0"
                    x-transition:leave-end="translate-y-full"
                    class="fixed bottom-0 left-0 right-0 bg-white rounded-t-[32px] shadow-[0_-12px_40px_rgba(0,0,0,0.15)] z-50
                pb-6 pt-4 px-6">

                    <!-- iOS Handle Bar -->
                    <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-4"></div>

                    <h3 class="text-center font-bold text-gray-800 text-lg mb-3">Pilih Lembaga</h3>

                    <div class="max-h-[50vh] overflow-y-auto space-y-2 pr-1">
                        @foreach($lembagas as $l)
                        @php
                        // Auto ikon lembaga
                        $icon = 'business-outline';
                        $name = strtolower($l->nama);
                        if(str_contains($name,'sma') || str_contains($name,'sma')) $icon='book-outline';
                        if(str_contains($name,'smp') || str_contains($name,'smp') || str_contains($name,'tsanawiyah')) $icon='school-outline';
                        if(str_contains($name,'sd') || str_contains($name,'sd')) $icon='library-outline';
                        if(str_contains($name,'tk') || str_contains($name,'paud') || str_contains($name,'ra')) $icon='happy-outline';
                        if(str_contains($name,'tahfidz') || str_contains($name,'tahfidz')) $icon='mosque-outline';
                        @endphp

                        <button type="button"
                            @click="selectedName='{{ $l->nama }}'; selectedValue='{{ $l->id }}'; open=false"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200
                       bg-white hover:bg-gray-50 transition-all duration-200 text-gray-800">

                            <ion-icon name="{{ $icon }}" class="text-2xl text-gray-700"></ion-icon>
                            <span class="font-medium">{{ $l->nama }}</span>
                        </button>
                        @endforeach
                    </div>

                    <button @click="open=false"
                        class="w-full mt-5 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 transition font-semibold text-gray-700">
                        Tutup
                    </button>
                </div>
            </div>
            <!-- SUBMIT -->
            <button class="submit-btn">
                <ion-icon name="send-outline"></ion-icon>
                KIRIM PENDAFTARAN
            </button>
        </form>
    </div>

</body>

</html>