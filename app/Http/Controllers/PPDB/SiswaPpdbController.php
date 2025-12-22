<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\SiswaPpdb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class SiswaPpdbController extends Controller
{
    public function index()
{
    $wali = Auth::guard('ppdb')->user();

    // ⚠️ Hanya data milik wali login yang muncul!
    $siswas = SiswaPpdb::where('wali_id', $wali->id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('ppdb.siswa.index', compact('wali', 'siswas'));
}

    public function create()
    {
        $wali = Auth::guard('ppdb')->user();
        $lembagas = \App\Models\Lembaga::select('id', 'nama')->get();

        return view('ppdb.siswa.create', compact('wali', 'lembagas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'jenis_kelamin'  => 'required|in:L,P',
            'tempat_lahir'   => 'required|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'required|string|max:255',
            'lembaga_id'     => 'required|exists:lembagas,id',
            'foto'           => 'nullable|mimes:jpeg,png,jpg|max:2048',
        ]);

        $wali = Auth::guard('ppdb')->user();

        $data = [
            'wali_id'       => $wali->id,
            'nama_lengkap'  => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'lembaga_id'    => $request->lembaga_id,
            'status'        => 'baru',
        ];

        /** Auto Kode Pendaftaran */
        $increment = SiswaPpdb::max('id') + 1;
        $data['kode_pendaftaran'] = 'PPDB-' . date('Y') . '-' . str_pad($increment, 5, '0', STR_PAD_LEFT);

        /** Upload Foto */
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store("ppdb/foto", 'public');
        }

        /** Simpan Data */
        $siswa = SiswaPpdb::create($data);

        /** Generate QR Code */
        $qrPath = "ppdb/qr/{$siswa->id}.png";
        Storage::disk('public')->put($qrPath, QrCode::format('png')
            ->size(300)
            ->generate($siswa->kode_pendaftaran));
        $siswa->update(['qr_code' => $qrPath]);

        return redirect()
            ->route('ppdb.siswa.show', $siswa->id)
            ->with('success', 'Data calon siswa berhasil disimpan!');
    }


    public function show($id)
    {
        $wali = Auth::guard('ppdb')->user();
        $siswa = SiswaPpdb::where('wali_id', $wali->id)->findOrFail($id);

        return view('ppdb.siswa.show', compact('siswa', 'wali'));
    }

    public function edit($id)
    {
        $wali = Auth::guard('ppdb')->user();
        $siswa = SiswaPpdb::where('wali_id', $wali->id)->findOrFail($id);
        $lembagas = \App\Models\Lembaga::select('id', 'nama')->get();

        if ($siswa->status !== 'proses_verifikasi') {
            return redirect()->route('ppdb.siswa.show', $siswa->id)
                ->with('error', 'Data tidak dapat diubah karena sudah diverifikasi.');
        }

        return view('ppdb.siswa.edit', compact('siswa', 'lembagas'));
    }

    public function update(Request $request, $id)
    {
        $wali = Auth::guard('ppdb')->user();
        $siswa = SiswaPpdb::where('wali_id', $wali->id)->findOrFail($id);

        if ($siswa->status !== 'proses_verifikasi') {
            return back()->with('error', 'Data tidak dapat diubah setelah verifikasi!');
        }

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nik'            => 'required|digits:16|unique:siswa_ppdb,nik,' . $siswa->id,
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'required|string|max:255',
            'lembaga_id'     => 'required|exists:lembagas,id',
            'rt'             => 'nullable|string|max:5',
            'rw'             => 'nullable|string|max:5',
            'desa'           => 'nullable|string|max:100',
            'kecamatan'      => 'nullable|string|max:100',
            'kabupaten'      => 'nullable|string|max:100',
            'provinsi'       => 'nullable|string|max:100',
            'kode_pos'       => 'nullable|string|max:10',
            'foto'           => 'nullable|image|max:2048',
        ]);

        // 📌 Handle Foto PPDB
        if ($request->hasFile('foto')) {
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }

            $validated['foto'] = $request->file('foto')->store('ppdb/foto', 'public');
        }

        $siswa->update($validated);

        return redirect()
            ->route('ppdb.siswa.show', $siswa->id)
            ->with('success', 'Data PPDB berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $siswa = SiswaPpdb::where('wali_id', auth('ppdb')->id())
            ->where('status', 'baru')
            ->findOrFail($id);

        $siswa->delete();

        return back()->with('success', 'Data calon siswa berhasil dihapus.');
    }
}
