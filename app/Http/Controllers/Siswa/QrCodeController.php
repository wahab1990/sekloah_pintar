<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function index()
    {
        $student = Auth::guard('siswa')->user();

        // Data yang akan dimasukkan ke QR
        $qrData = json_encode([
            'nis' => $student->nis,
            'nama' => $student->nama,
        ]);

        // Generate QR Code (SVG)
        $qrCode = QrCode::size(220)
            ->style('round')
            ->eye('circle')
            ->color(0, 0, 0) // biru keunguan (indigo)
            ->generate($student->nis);


        return view('siswa.qrcode', compact('student', 'qrCode'));
    }
}
