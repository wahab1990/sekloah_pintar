<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class FrontPengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Announcement::where('is_active', 1)
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(6);

        return view('frontpage.pengumuman.index', compact('pengumuman'));
    }

    public function show($id)
    {
        $post = Announcement::where('id', $id)
            ->where('is_active', 1)
            ->firstOrFail();

        // Pengumuman lainnya sebagai rekomendasi
        $recent = Announcement::where('id', '!=', $post->id)
            ->where('is_active', 1)
            ->orderBy('tanggal_mulai', 'desc')
            ->take(5)
            ->get();

        return view('frontpage.pengumuman.show', compact('post', 'recent'));
    }
}
