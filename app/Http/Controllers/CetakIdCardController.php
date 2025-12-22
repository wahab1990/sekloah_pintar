<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CetakIdCardController extends Controller
{
    public function cetak(Siswa $siswa)
    {
        // Foto siswa → base64 agar muncul di PDF
        $fotoPath = $siswa->foto && file_exists(public_path('storage/' . $siswa->foto))
            ? public_path('storage/' . $siswa->foto)
            : (file_exists(public_path('images/user.png'))
                ? public_path('images/user.png')
                : null);

        $foto = $fotoPath ? base64_encode(file_get_contents($fotoPath)) : '';

        // Buat QR Code base64
        $qr = base64_encode(
            QrCode::format('png')
                ->size(140)
                ->margin(1)
                ->generate($siswa->nis)
        );

        return Pdf::loadView('cetak.id-card', [
            'siswa' => $siswa,
            'foto' => $foto,
            'qr' => $qr,
        ])
            ->setPaper([0, 0, 242.65, 153.0], 'landscape')
            ->stream("ID-CARD-{$siswa->nis}.pdf");
    }

    public function massalKelas($kelas_id)
    {
        $siswas = Siswa::where('kelas_id', $kelas_id)
            ->with('kelas')
            ->orderBy('nama')
            ->get();

        if ($siswas->isEmpty()) {
            abort(404, 'Tidak ada siswa di kelas ini.');
        }

        return Pdf::loadView('cetak.id-card-massal', [
            'siswas' => $siswas,
        ])
            ->setPaper([0, 0, 242.65, 153.0], 'landscape')
            ->stream("ID-CARD-KELAS-{$siswas->first()->kelas->nama_kelas}.pdf");
    }

    public function cetakKartuSiswa($siswa_id)
    {
        $siswa = Siswa::findOrFail($siswa_id);

        $setting = \App\Models\CardSetting::where('type', 'siswa')->first();
        $template = $setting ? $setting->template : \App\Models\CardTemplate::where('type', 'siswa')->first();

        return view('cetak.kartu-siswa', compact('siswa', 'setting', 'template'));
    }
}
