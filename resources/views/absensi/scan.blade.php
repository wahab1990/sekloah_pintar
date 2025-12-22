<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Absensi Siswa</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        .flash-animate {
            animation: flashFade 0.4s ease-in-out;
        }

        @keyframes flashFade {
            0% {
                opacity: 0.8;
            }

            100% {
                opacity: 0;
            }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-700 to-indigo-900 text-white relative overflow-hidden">

    <!-- 🌟 Header -->
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold flex items-center justify-center gap-2">
            <ion-icon name="qr-code-outline" class="text-3xl"></ion-icon>
            Scan Absensi Siswa
        </h1>
        <p class="text-sm opacity-90 mt-1">
            Arahkan kamera ke QR ID Card siswa untuk mencatat kehadiran.
        </p>
    </div>

    <!-- 🎥 Kamera Preview -->
    <div class="relative w-full max-w-sm aspect-[3/4] bg-black rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20">
        <video id="preview" class="w-full h-full object-cover" autoplay playsinline></video>
        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
            <div class="w-48 h-48 border-4 border-indigo-400 rounded-2xl animate-pulse"></div>
        </div>
    </div>

    <!-- 🔁 Tombol Tukar Kamera -->
    <button id="switchCam" class="mt-4 flex items-center gap-2 bg-white/10 px-4 py-2 rounded-lg border border-white/20 hover:bg-white/20 transition text-sm">
        <ion-icon name="camera-reverse-outline"></ion-icon> Tukar Kamera
    </button>

    <!-- 🧾 Hasil Scan -->
    <div id="result" class="hidden mt-6 w-full max-w-sm text-center text-sm font-semibold p-4 rounded-xl shadow-lg transition-all duration-500"></div>

    <!-- 🔙 Kembali -->
    <button onclick="history.back()" class="mt-8 flex items-center gap-2 text-white/80 hover:text-white text-sm font-medium transition">
        <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke halaman sebelumnya
    </button>

    <!-- ✨ Efek Flash -->
    <div id="flash" class="hidden fixed inset-0 bg-white pointer-events-none z-50"></div>

    <!-- 📷 Instascan -->
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const video = document.getElementById('preview');
            const resultBox = document.getElementById('result');
            const flash = document.getElementById('flash');
            const switchCam = document.getElementById('switchCam');
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let cameras = [];
            let currentCamIndex = 0;
            let lastScan = 0;

            /** 🌈 Efek Flash */
            function flashScreen(color) {
                flash.style.background = color;
                flash.classList.remove('hidden');
                flash.classList.add('flash-animate');
                setTimeout(() => {
                    flash.classList.add('hidden');
                    flash.classList.remove('flash-animate');
                }, 400);
            }

            /** 🔊 Text-to-Speech (Bahasa Indonesia) */
            function speak(text, tone = 'normal') {
                if (!window.speechSynthesis) return;
                const utter = new SpeechSynthesisUtterance(text);
                utter.lang = 'id-ID';
                utter.rate = 1.05;
                utter.volume = 1;
                utter.pitch = tone === 'error' ? 0.8 : tone === 'alert' ? 1.2 : 1;
                const voices = window.speechSynthesis.getVoices();
                const indoVoice = voices.find(v => v.lang.startsWith('id')) || voices.find(v => v.lang.startsWith('en'));
                if (indoVoice) utter.voice = indoVoice;
                window.speechSynthesis.cancel();
                window.speechSynthesis.speak(utter);
            }

            /** 🎥 Scanner */
            const scanner = new Instascan.Scanner({
                video,
                mirror: false
            });
            scanner.addListener('scan', content => {
                const now = Date.now();
                if (now - lastScan < 3000) return;
                lastScan = now;

                resultBox.classList.remove('hidden');
                resultBox.textContent = 'Memproses absensi...';
                resultBox.className = 'mt-6 w-full max-w-sm text-center p-4 rounded-xl bg-yellow-500 text-black font-semibold shadow-lg';

                fetch("{{ route('absensi.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({
                            nis: content
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        resultBox.textContent = data.message;
                        if (data.status === 'success') {
                            flashScreen('rgba(16,185,129,0.9)');
                            resultBox.className = 'mt-6 w-full max-w-sm text-center p-4 rounded-xl bg-green-500 text-white font-semibold shadow-lg';

                            // 💬 Tampilkan keterangan keterlambatan
                            if (data.terlambat_menit && data.terlambat_menit > 0) {
                                resultBox.innerHTML = `${data.message}<br><span class="text-sm text-yellow-200">Terlambat ${data.terlambat_menit} menit</span>`;
                                speak(`Absensi berhasil untuk ${data.siswa ?? 'siswa'}. Anda Terlambat ${data.terlambat_menit} menit.`);
                            } else {
                                resultBox.innerHTML = `${data.message}<br><span class="text-sm text-green-200">Tepat waktu</span>`;
                                speak(`Absensi berhasil untuk ${data.siswa ?? 'siswa'}. Tepat waktu.`);
                            }

                        } else if (data.status === 'error') {
                            flashScreen('rgba(239,68,68,0.9)');
                            resultBox.className = 'mt-6 w-full max-w-sm text-center p-4 rounded-xl bg-red-500 text-white font-semibold shadow-lg';
                            speak('Siswa tidak ditemukan, silakan ulangi.', 'error');

                        } else {
                            flashScreen('rgba(234,179,8,0.9)');
                            resultBox.className = 'mt-6 w-full max-w-sm text-center p-4 rounded-xl bg-yellow-400 text-black font-semibold shadow-lg';
                            speak('Siswa sudah absen hari ini.', 'alert');
                        }

                    })
                    .catch(err => {
                        console.error(err);
                        flashScreen('rgba(239,68,68,0.9)');
                        resultBox.textContent = 'Gagal mengirim data ke server!';
                        resultBox.className = 'mt-6 w-full max-w-sm p-4 rounded-xl bg-red-600 text-white font-semibold shadow-lg';
                        speak('Terjadi kesalahan koneksi ke server.', 'error');
                    });
            });

            /** 🎥 Kamera aktif */
            Instascan.Camera.getCameras().then(cams => {
                cameras = cams;
                if (cameras.length > 0) {
                    const backCam = cameras.find(cam => cam.name.toLowerCase().includes('back')) || cameras[0];
                    currentCamIndex = cameras.indexOf(backCam);
                    scanner.start(backCam);
                } else {
                    resultBox.classList.remove('hidden');
                    resultBox.textContent = 'Kamera tidak terdeteksi!';
                    resultBox.className = 'mt-6 w-full max-w-sm p-4 rounded-xl bg-red-600 text-white font-semibold shadow-lg';
                    speak('Kamera tidak terdeteksi.', 'error');
                }
            });

            /** 🔁 Tukar Kamera */
            switchCam.addEventListener('click', () => {
                if (cameras.length > 1) {
                    currentCamIndex = (currentCamIndex + 1) % cameras.length;
                    scanner.start(cameras[currentCamIndex]);
                    speak('Kamera diganti.', 'alert');
                } else {
                    speak('Hanya satu kamera tersedia.', 'alert');
                }
            });
        });
    </script>
</body>

</html>