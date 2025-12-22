<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AbsensiGuru;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiGuruController extends Controller
{
    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today();

        $absensi = AbsensiGuru::where('guru_id', $guru->id)
            ->whereDate('tanggal', $today)
            ->first();

        $riwayat = AbsensiGuru::where('guru_id', $guru->id)
            ->orderByDesc('tanggal')
            ->take(7)
            ->get();

        return view('guru.absensi.index', compact('guru', 'absensi', 'riwayat'));
    }

    public function checkin(Request $request)
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today();

        $path = null;
        if ($request->has('foto')) {
            $image = $request->file('foto');
            $path = $image->store('absensi_guru', 'public');
        }

        $absen = AbsensiGuru::updateOrCreate(
            ['guru_id' => $guru->id, 'tanggal' => $today],
            [
                'lembaga_id' => $guru->lembaga_id,
                'jam_masuk' => now(),
                'status' => 'hadir',
                'foto' => $path
            ]
        );

        return response()->json(['success' => true, 'msg' => 'Check-in berhasil!', 'data' => $absen]);
    }

    public function checkout()
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today();

        $absen = AbsensiGuru::where('guru_id', $guru->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absen) {
            return response()->json(['success' => false, 'msg' => 'Anda belum check-in!']);
        }

        $absen->update(['jam_pulang' => now()]);

        return response()->json(['success' => true, 'msg' => 'Check-out berhasil!']);
    }
}
