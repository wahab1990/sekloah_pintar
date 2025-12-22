<?php

namespace App\Http\Controllers;

use App\Models\Yayasan;
use App\Models\Frontpage;
use App\Models\FrontpageHero;
use App\Models\FrontpageProgram;
use App\Models\FrontpageUnit;
use App\Models\FrontpageGallery;
use App\Models\FrontpageTestimoni;
use App\Models\Post;
use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrontpageController extends Controller
{
    public function index()
    {
        $setting = Yayasan::first();
        $fp      = Frontpage::first();

        $nama  = $setting->nama ?? 'Portal Pesantren';
        $warna = $setting->warna_tema ?? '#10b981';

        $logoPath = (!empty($setting?->logo) && Storage::disk('public')->exists($setting->logo))
            ? asset('storage/' . $setting->logo)
            : asset('images/favicon.png');

        // =======================
        // HERO SECTION
        // =======================
        $heroes = FrontpageHero::where('is_active', 1)
            ->orderBy('order')
            ->get();

        if ($heroes->count() === 0) {
            $heroes = collect([
                (object)[
                    'image' => 'https://source.unsplash.com/1600x900?islamic-school',
                    'title' => 'Selamat Datang di Pesantren Kami',
                    'subtitle' => 'Membangun Generasi Qur’ani Berakhlak Mulia'
                ],
                (object)[
                    'image' => 'https://source.unsplash.com/1600x901?pesantren',
                    'title' => 'Lingkungan Belajar Islami',
                    'subtitle' => 'Pendidikan Disertai Nilai-Nilai Keislaman'
                ],
                (object)[
                    'image' => 'https://source.unsplash.com/1600x902?mosque',
                    'title' => 'Masa Depan yang Lebih Cerah',
                    'subtitle' => 'Menggapai Cita & Ridho Ilahi'
                ],
            ]);
        }

        // Data frontpage lainnya
        $programs  = FrontpageProgram::where('is_active', 1)->orderBy('order')->get();
        $units     = FrontpageUnit::where('is_active', 1)->orderBy('order')->get();
        $galleries = FrontpageGallery::where('is_active', 1)->orderBy('order')->get();
        $testis    = FrontpageTestimoni::where('is_active', 1)->orderBy('order')->get();

        $posts = Post::where('is_published', 1)
            ->orderByDesc('published_at')
            ->take(6)
            ->get();

        $announcements = Announcement::where('is_active', 1)
            ->orderByDesc('tanggal_mulai')
            ->take(4)
            ->get();

        // SEO
        $seoTitle       = $fp->seo_title ?? $nama;
        $seoDescription = $fp->seo_description ?? Str::limit($setting->deskripsi ?? $nama, 150);
        $seoOgImage     = $fp->seo_og_image
            ? asset('storage/' . $fp->seo_og_image)
            : $logoPath;

        // WhatsApp
        $waNumber = $fp->whatsapp_chat_number ?: ($setting?->telepon ?? null);
        $waNumberClean = $waNumber ? preg_replace('/\D/', '', $waNumber) : null;
        $waText = $fp->whatsapp_chat_text
            ?? 'Assalamualaikum, saya ingin bertanya tentang pendaftaran santri.';

        return view('frontpage.index', compact(
            'setting',
            'fp',
            'heroes', // <==== DITAMBAHKAN
            'nama',
            'warna',
            'logoPath',
            'programs',
            'units',
            'galleries',
            'testis',
            'posts',
            'announcements',
            'seoTitle',
            'seoDescription',
            'seoOgImage',
            'waNumberClean',
            'waText'
        ));

    }
    public function beritaIndex()
    {
        $setting = Yayasan::first();
        $fp      = Frontpage::first();

        $nama  = $setting->nama ?? 'Portal Pesantren';
        $warna = $setting->warna_tema ?? '#10b981';

        $logoPath = (!empty($setting?->logo) && \Storage::disk('public')->exists($setting->logo))
            ? asset('storage/' . $setting->logo)
            : asset('images/favicon.png');

        // Ambil berita terpublish dengan pagination
        $posts = Post::published()
            ->orderByDesc('published_at')
            ->paginate(9);

        // SEO Basic untuk halaman berita
        $seoTitle = 'Berita — ' . $nama;
        $seoDescription = $fp->seo_description ?? 'Kumpulan berita terbaru dari ' . $nama;
        $seoOgImage = $logoPath;

        // WhatsApp
        $waNumber = $fp?->whatsapp_chat_number ?: ($setting?->telepon ?? null);
        $waNumberClean = $waNumber ? preg_replace('/\D/', '', $waNumber) : null;
        $waText = $fp->whatsapp_chat_text
            ?? 'Assalamualaikum, saya ingin bertanya tentang informasi berita.';

        return view('frontpage.berita-index', compact(
            'setting',
            'fp',
            'nama',
            'warna',
            'logoPath',
            'posts',
            'seoTitle',
            'seoDescription',
            'seoOgImage',
            'waNumberClean',
            'waText',
        ));
    }

    public function beritaDetail(string $slug)
    {
        $setting = Yayasan::first();
        $fp      = Frontpage::first();

        $nama  = $setting->nama ?? 'Portal Pesantren';
        $warna = $setting->warna_tema ?? '#10b981';

        $logoPath = (!empty($setting?->logo) && \Storage::disk('public')->exists($setting->logo))
            ? asset('storage/' . $setting->logo)
            : asset('images/favicon.png');

        $post = Post::where('slug', $slug)
            ->where('is_published', 1)
            ->firstOrFail();

        // 🔎 SEO khusus berita
        $seoTitle = ($fp->seo_title ?? $nama) . ' — ' . $post->title;

        $seoDescription = $post->seo_description
            ?? Str::limit(strip_tags($post->excerpt ?? $post->content ?? ($fp->seo_description ?? $nama)), 160);

        $seoOgImage = $post->image
            ? asset('storage/' . $post->image)
            : ($fp?->seo_og_image
                ? asset('storage/' . $fp->seo_og_image)
                : $logoPath);

        // ✅ WHATSAPP (SAMA DENGAN INDEX)
        $waNumber = $fp?->whatsapp_chat_number ?: ($setting?->telepon ?? null);
        $waNumberClean = $waNumber ? preg_replace('/\D/', '', $waNumber) : null;
        $waText = $fp->whatsapp_chat_text
            ?? 'Assalamualaikum, saya ingin bertanya tentang pendaftaran santri.';

        // Berita lain
        $recentPosts = Post::where('is_published', 1)
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        return view('frontpage.berita-detail', compact(
            'setting',
            'fp',
            'nama',
            'warna',
            'logoPath',
            'post',
            'recentPosts',
            'seoTitle',
            'seoDescription',
            'seoOgImage',
            'waNumberClean',
            'waText',

        ));
    }

    public function pengumumanIndex()
{
    $setting = Yayasan::first();
    $fp      = Frontpage::first();

    $nama  = $setting->nama ?? 'Portal Pesantren';
    $warna = $setting->warna_tema ?? '#10b981';

    $logoPath = (!empty($setting?->logo) && \Storage::disk('public')->exists($setting->logo))
        ? asset('storage/' . $setting->logo)
        : asset('images/favicon.png');

    $pengumuman = Announcement::where('is_active', 1)
        ->orderByDesc('tanggal_mulai')
        ->paginate(9);

    // SEO
    $seoTitle = 'Pengumuman — ' . $nama;
    $seoDescription = 'Informasi terbaru mengenai kegiatan pesantren.';
    $seoOgImage = $logoPath;

    // WhatsApp
    $waNumber = $fp?->whatsapp_chat_number ?: ($setting?->telepon ?? null);
    $waNumberClean = $waNumber ? preg_replace('/\D/', '', $waNumber) : null;
    $waText = $fp->whatsapp_chat_text ?? 'Assalamualaikum, saya ingin bertanya terkait pengumuman.';

    return view('frontpage.pengumuman-index', compact(
        'setting',
        'fp',
        'nama',
        'warna',
        'logoPath',
        'pengumuman',
        'seoTitle',
        'seoDescription',
        'seoOgImage',
        'waNumberClean',
        'waText'
    ));
}

public function pengumumanDetail($id)
{
    $setting = Yayasan::first();
    $fp      = Frontpage::first();

    $nama  = $setting->nama ?? 'Portal Pesantren';
    $warna = $setting->warna_tema ?? '#10b981';

    $logoPath = (!empty($setting?->logo) && \Storage::disk('public')->exists($setting->logo))
        ? asset('storage/' . $setting->logo)
        : asset('images/favicon.png');

    $post = Announcement::where('is_active', 1)
        ->findOrFail($id);

    // SEO khusus detail
    $seoTitle = $post->judul . ' — ' . $nama;
    $seoDescription = Str::limit(strip_tags($post->isi), 160);
    $seoOgImage = $logoPath;

    // WhatsApp
    $waNumber = $fp?->whatsapp_chat_number ?: ($setting?->telepon ?? null);
    $waNumberClean = $waNumber ? preg_replace('/\D/', '', $waNumber) : null;
    $waText = $fp->whatsapp_chat_text ?? 'Assalamualaikum, saya ingin bertanya mengenai pengumuman ini.';

    $recentPosts = Announcement::where('is_active', 1)
        ->where('id', '!=', $post->id)
        ->orderByDesc('tanggal_mulai')
        ->take(5)
        ->get();

    return view('frontpage.pengumuman-show', compact(
        'setting',
        'fp',
        'nama',
        'warna',
        'logoPath',
        'post',
        'recentPosts',
        'seoTitle',
        'seoDescription',
        'seoOgImage',
        'waNumberClean',
        'waText'
    ));
}

}
