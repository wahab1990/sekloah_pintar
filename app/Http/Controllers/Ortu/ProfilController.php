<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\WaliSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        // ✅ Ambil wali dari session autentikasi guard ortu
        $wali = auth('ortu')->user();

        if (!$wali) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login dahulu.');
        }

        return view('ortu.profil.index', compact('wali'));
    }

    public function update(Request $request)
    {
        $wali = auth('ortu')->user();

        if (!$wali) {
            return back()->with('error', 'Data wali tidak ditemukan.');
        }

        $request->validate([
            'nama'        => 'required|string|max:255',
            'email'       => 'required|email|unique:wali_santris,email,' . $wali->id,
            'no_hp'       => 'nullable|string|max:20',
            'alamat'      => 'nullable|string|max:255',
            'pekerjaan'   => 'nullable|string|max:100',
            'daily_limit' => 'nullable|numeric|min:1000|max:10000000',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'    => 'nullable|min:6|confirmed',
        ]);

        // ✅ Update field dasar
        $wali->update([
            'nama'        => $request->nama,
            'email'       => $request->email,
            'no_hp'       => $request->no_hp,
            'alamat'      => $request->alamat,
            'pekerjaan'   => $request->pekerjaan,
            'daily_limit' => $request->daily_limit,
        ]);

        // ✅ Update password jika diisi
        if ($request->filled('password')) {
            $wali->password = Hash::make($request->password);
        }

        // ✅ Update foto
        if ($request->hasFile('foto')) {

            // Hapus file lama jika ada
            if ($wali->foto && Storage::disk('public')->exists($wali->foto)) {
                Storage::disk('public')->delete($wali->foto);
            }

            $wali->foto = $request->file('foto')->store('wali_santri', 'public');
        }

        $wali->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
