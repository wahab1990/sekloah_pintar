<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Produk;

class PendaftaranAplikasiController extends Controller
{
    /**
     * Tampilkan form pendaftaran aplikasi
     */
    public function create()
{
    $produk = Produk::all();

    return view('front.daftar-aplikasi', compact('produk'));
}


    /**
     * Simpan pendaftaran aplikasi
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id'      => 'required|exists:produk,id',
            'nama_instansi'  => 'required|string|max:255',
            'jenis_instansi' => 'required|in:sekolah,pesantren,umkm,yayasan,lainnya',
            'model_layanan'  => 'required|in:saas,source_code',
            'domain'         => 'nullable|string|max:255',
            'subdomain'      => 'nullable|string|max:255',
        ]);

        // Safety: minimal salah satu domain / subdomain terisi jika SaaS
        if ($data['model_layanan'] === 'saas' && empty($data['domain']) && empty($data['subdomain'])) {
            return back()
                ->withErrors(['domain' => 'Isi domain atau subdomain untuk layanan SaaS.'])
                ->withInput();
        }

        Application::create([
            'produk_id'      => $data['produk_id'],
            'pelanggan_id'   => session('pelanggan_id'),
            'nama_instansi'  => $data['nama_instansi'],
            'jenis_instansi' => $data['jenis_instansi'],
            'model_layanan'  => $data['model_layanan'],
            'domain'         => $data['domain'] ?: null,
            'subdomain'      => $data['subdomain'] ?: null,
            'status'         => 'pending',
        ]);

        return redirect('/')
            ->with('success', 'Pendaftaran berhasil. Menunggu verifikasi admin.');
    }
}
