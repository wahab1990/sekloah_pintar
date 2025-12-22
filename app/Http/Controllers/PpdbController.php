<?php

namespace App\Http\Controllers;

use App\Models\Ppdb;
use App\Models\Lembaga;
use App\Models\Setting;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class PpdbController extends Controller
{
    public function create()
    {
        return view('ppdb.form', [
            'lembagas' => Lembaga::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|max:30',
            'nisn' => 'nullable|string|max:30',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required',
            'lembaga_id' => 'required|exists:lembagas,id',
            'alamat' => 'nullable|string',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
            'scan_kk' => 'nullable|file|max:4096',
            'scan_akta' => 'nullable|file|max:4096',
        ]);

        // Default status
        $data['status'] = 'menunggu';

        // Nomor Pendaftaran
        $data['kode_pendaftaran'] = 'PPDB-' . date('Y') . '-' . strtoupper(Str::random(5));

        // Upload Files
        $data['foto']      = $request->file('foto')?->store('ppdb/foto', 'public');
        $data['scan_kk']   = $request->file('scan_kk')?->store('ppdb/kk', 'public');
        $data['scan_akta'] = $request->file('scan_akta')?->store('ppdb/akta', 'public');

        // Simpan Data
        $ppdb = Ppdb::create($data);

        // Buat QR Code
        $nomor = $ppdb->kode_pendaftaran;
        $url   = url('/ppdb/cetak/' . $nomor);

        $folder = public_path('storage/ppdb/qr');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0777, true);
        }

        $qrPath = 'ppdb/qr/' . $nomor . '.png';
        QrCode::format('png')->size(300)->generate($url, public_path('storage/' . $qrPath));

        $ppdb->update(['qr_code' => $qrPath]);
        // WA Notif
        if (function_exists('send_wa_ppdb')) {
            send_wa_ppdb($ppdb);
        }

        return redirect()->route('ppdb.sukses', ['nomor' => $nomor]);
    }

    public function cek(Request $request)
    {
        $ppdb = Ppdb::where('kode_pendaftaran', $request->kode)->first();
        return view('ppdb.cek', compact('ppdb'));
    }

    public function sukses($nomor)
    {
        $pendaftar = Ppdb::where('kode_pendaftaran', $nomor)->firstOrFail();
        $setting = Setting::first();
        return view('ppdb.sukses', compact('pendaftar', 'setting'));
    }

    public function cetak($nomor)
    {
        $pendaftar = Ppdb::where('kode_pendaftaran', $nomor)->firstOrFail();
        $setting = \App\Models\Setting::first();

        return view('ppdb.cetak', compact('pendaftar', 'setting'));
    }

    public function statusForm()
    {
        return view('ppdb.status', ['setting' => Setting::first()]);
    }

    public function statusCheck(Request $request)
    {
        $request->validate(['kode' => 'required']);
        return redirect()->route('ppdb.track', ['nomor' => $request->kode]);
    }

    public function track($nomor)
    {
        $pendaftar = Ppdb::where('kode_pendaftaran', $nomor)->firstOrFail();
        return view('ppdb.track', ['pendaftar' => $pendaftar, 'setting' => Setting::first()]);
    }
}
