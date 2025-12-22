<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class SiswaProfilController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::guard('siswa')->user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ];

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path = $request->file('foto')->store('siswa/foto', 'public');
            $data['foto'] = $path;
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui ✅',
        ]);
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::guard('siswa')->user();

        // Cek password lama
        if (!Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai ❌',
            ], 200);
        }

        // Update password
        $user->update(['password' => Hash::make($request->password_baru)]);

        // Pastikan respon JSON 100%
        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui ✅',
        ], 200, ['Content-Type' => 'application/json']);
    }
}
