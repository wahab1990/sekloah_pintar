@extends('guru.layouts.app')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold text-indigo-600 flex items-center gap-2">
        <ion-icon name="camera-outline" class="text-3xl"></ion-icon> Absensi Wajah Guru
    </h1>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Kamera -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-md">
            <h2 class="font-semibold mb-3">Kamera Wajah</h2>
            <video id="camera" autoplay playsinline class="w-full rounded-xl shadow"></video>
            <canvas id="snapshot" class="hidden"></canvas>

            <div class="mt-4 flex gap-3">
                <button id="checkInBtn" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:scale-105">Check-In</button>
                <button id="checkOutBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:scale-105">Check-Out</button>
            </div>
        </div>

        <!-- Riwayat -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-md">
            <h2 class="font-semibold mb-3">Riwayat Absensi Terbaru</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left border-b border-gray-200 dark:border-gray-700">
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ ucfirst($r->status) }}</td>
                            <td>{{ $r->jam_masuk ?? '-' }}</td>
                            <td>{{ $r->jam_pulang ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const camera = document.getElementById('camera');
const canvas = document.getElementById('snapshot');
const checkInBtn = document.getElementById('checkInBtn');
const checkOutBtn = document.getElementById('checkOutBtn');

navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => camera.srcObject = stream)
.catch(err => alert("Gagal mengakses kamera: " + err));

checkInBtn.addEventListener('click', () => captureAndSend('{{ route('guru.absensi.checkin') }}'));
checkOutBtn.addEventListener('click', () => captureAndSend('{{ route('guru.absensi.checkout') }}'));

function captureAndSend(url) {
    const context = canvas.getContext('2d');
    canvas.width = camera.videoWidth;
    canvas.height = camera.videoHeight;
    context.drawImage(camera, 0, 0);

    canvas.toBlob(blob => {
        const formData = new FormData();
        formData.append('foto', blob, 'snapshot.png');

        fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(res => res.json())
        .then(data => alert(data.msg));
    });
}
</script>
@endsection
