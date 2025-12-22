<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TujuanPembelajaran;
use Illuminate\Support\Facades\Auth;

class TPController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|integer',
            'nama_tp' => 'required|string|max:255',
        ]);

        // Hitung nomor TP terakhir di mapel ini
        $last = TujuanPembelajaran::where('mapel_id', $request->mapel_id)
            ->orderBy('id', 'desc')
            ->first();

        $number = $last ? ((int) str_replace('TP-', '', $last->kode_tp) + 1) : 1;
        $kodeTp = 'TP-' . str_pad($number, 2, '0', STR_PAD_LEFT);

        // Simpan data TP
        TujuanPembelajaran::create([
            'mapel_id' => $request->mapel_id,
            'kode_tp' => $kodeTp,
            'deskripsi_tp' => $request->nama_tp,
        ]);

        return back()->with('success', 'Tujuan Pembelajaran berhasil ditambahkan!');
    }
    public function destroy($id)
{
    $tp = TujuanPembelajaran::findOrFail($id);
    $tp->delete();

    return back()->with('success', 'Tujuan Pembelajaran berhasil dihapus!');
}

}
