<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\SiswaPpdb;
use Illuminate\Support\Facades\Auth;

class PpdbDashboardController extends Controller
{
    public function index()
    {
        $wali  = Auth::guard('ppdb')->user();
        $siswas = SiswaPpdb::where('wali_id', $wali->id)->with('lembaga')->get();

        return view('ppdb.dashboard.index', compact('wali', 'siswas'));
    }
}
