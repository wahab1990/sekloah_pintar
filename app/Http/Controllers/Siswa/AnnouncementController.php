<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        // Ambil pengumuman yang aktif, urut terbaru
        $announcements = Announcement::where('is_active', true)
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(10);

        return view('siswa.announcements.index', compact('announcements'));
    }

    public function show($id)
    {
        $announcement = Announcement::findOrFail($id);

        return view('siswa.announcements.show', compact('announcement'));
    }
}
