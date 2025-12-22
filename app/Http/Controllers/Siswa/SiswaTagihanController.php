<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class SiswaTagihanController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $tagihan = Tagihan::where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal_tagih')
            ->get();

        return view('siswa.tagihan', compact('tagihan'));
    }
}
