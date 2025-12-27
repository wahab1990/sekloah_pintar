<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Application;

class ApplicationStatusController extends Controller
{
    public function index()
    {
        $pelangganId = session('pelanggan_id');

        if (! $pelangganId) {
            return redirect('/member/login');
        }

        $applications = Application::with('produk')
            ->where('pelanggan_id', $pelangganId)
            ->latest()
            ->get();

        return view('member.applications.index', compact('applications'));
    }
}
