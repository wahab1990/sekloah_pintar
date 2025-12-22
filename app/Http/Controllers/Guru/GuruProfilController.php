<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuruProfilController extends Controller
{
    public function index()
    {
        $guru = auth('guru')->user();

        if (!$guru) {
            abort(403, 'Akses hanya untuk guru.');
        }

        return view('guru.profil', compact('guru'));
    }

    public function updateProfil(Request $request)
    {
        $guru = auth('guru')->user();
        if (!$guru) abort(403);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:gurus,email,' . $guru->id,
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'jk' => 'nullable|in:L,P',
            'tempatlahir' => 'nullable|string|max:100',
            'tanggallahir' => 'nullable|date',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'nama','email','telepon','alamat','jk','tempatlahir','tanggallahir'
        ]);

        if ($request->hasFile('foto')) {
            if ($guru->foto && Storage::disk('public')->exists($guru->foto)) {
                Storage::disk('public')->delete($guru->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $guru = auth('guru')->user();
        if (!$guru) abort(403);

        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $guru->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}
