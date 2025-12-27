<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\PelangganAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));
        $auth = PelangganAuth::where('pelanggan_id', $pelanggan->id)->first();

        return view('member.profile', compact('pelanggan', 'auth'));
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

        // ======================
        // NORMALIZE INPUT
        // ======================
        $noWaNormalized = normalize_wa($request->no_wa);

        // ======================
        // VALIDASI DASAR
        // ======================
        $request->validate([
            'nama'       => 'required|string|max:255',
            'no_wa'      => 'required|string|max:20',
            'kota'       => 'nullable|string|max:100',
            'perusahaan' => 'nullable|string|max:255',
            'catatan'    => 'nullable|string',
        ]);

        // ======================
        // VALIDASI UNIQUE MANUAL
        // ======================
        $exists = Pelanggan::where('no_wa', $noWaNormalized)
            ->where('id', '!=', $pelanggan->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'no_wa' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
                ])
                ->withInput();
        }

        // ======================
        // UPDATE DATA
        // ======================
        $pelanggan->update([
            'nama'       => $request->nama,
            'no_wa'      => $noWaNormalized,
            'kota'       => $request->kota,
            'perusahaan' => $request->perusahaan,
            'catatan'    => $request->catatan,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    private function normalizeWa(string $wa): string
    {
        $wa = preg_replace('/[^0-9]/', '', $wa) ?? '';
        if (Str::startsWith($wa, '0')) $wa = '62' . substr($wa, 1);
        if (!Str::startsWith($wa, '62')) $wa = '62' . $wa;
        return $wa;
    }

    public function updateAccount(Request $request)
    {
        $pelangganId = session('pelanggan_id');

        $auth = PelangganAuth::where('pelanggan_id', $pelangganId)->firstOrFail();

        // ======================
        // NORMALIZE EMAIL
        // ======================
        $emailNormalized = Str::lower(trim($request->email));

        // ======================
        // VALIDASI DASAR
        // ======================
        $request->validate([
            'email'    => 'required|email',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // ======================
        // VALIDASI UNIQUE MANUAL (RAMAH)
        // ======================
        $exists = PelangganAuth::whereRaw('LOWER(email) = ?', [$emailNormalized])
            ->where('id', '!=', $auth->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'email' => 'Email sudah digunakan oleh akun lain.',
                ])
                ->withInput();
        }

        // ======================
        // UPDATE DATA
        // ======================
        $auth->email = $emailNormalized;

        if ($request->filled('password')) {
            $auth->password = Hash::make($request->password);
        }

        $auth->save();

        return back()->with('success', 'Email / Password berhasil diperbarui.');
    }
}
