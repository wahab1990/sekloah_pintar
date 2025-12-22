<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use App\Models\GajiPegawai;

class GajiVerifikasiController extends Controller
{
    /**
     * Verifikasi Slip Gaji melalui QR
     */
    public function verifikasiSlip($id)
    {


        $gaji = GajiPegawai::with('guru', 'lembaga')->find($id);


        if (!$gaji) {
            return view('verifikasi.invalid', [
                'title' => 'Slip Tidak Ditemukan',
                'message' => 'Data slip gaji tidak valid atau sudah dihapus.'
            ]);
        }

        return view('verifikasi.slip', compact('gaji'));
    }

    /**
     * Verifikasi Tanda Tangan Digital Lembaga
     */
    public function verifikasiTtd($id)
    {
        $lembaga = Lembaga::find($id);

        if (!$lembaga) {
            return view('verifikasi.invalid', [
                'title' => 'Verifikasi Gagal',
                'message' => 'QR Tanda tangan digital tidak valid.'
            ]);
        }

        return view('verifikasi.ttd', compact('lembaga'));
    }
}
