<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class FrontPengumumanController extends Controller
{
    /**
     * List Pengumuman
     */
    public function index()
    {
        $pengumuman = Announcement::query()
            ->where('is_active', 1)
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(6);

        return view('frontpage.pengumuman-index', [
            'pengumuman' => $pengumuman,
        ]);
    }

    /**
     * Detail Pengumuman
     */
    public function show($id)
    {
        $post = Announcement::query()
            ->where('is_active', 1)
            ->findOrFail($id);

        $recent = Announcement::query()
            ->where('is_active', 1)
            ->where('id', '!=', $post->id)
            ->orderBy('tanggal_mulai', 'desc')
            ->take(5)
            ->get();

        return view('frontpage.pengumuman-show', [
            'post' => $post,
            'recent' => $recent,
        ]);
    }
}
