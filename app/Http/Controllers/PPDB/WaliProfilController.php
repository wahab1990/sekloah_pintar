<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WaliProfilController extends Controller
{
    public function index()
    {
        $wali = Auth::guard('ppdb')->user();
        return view('ppdb.profil.index', compact('wali'));
    }

    public function update(Request $request)
    {
        $wali = Auth::guard('ppdb')->user();

        // Validasi format nomor WA
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email|max:255|unique:wali_ppdb,email,' . $wali->id,
            'no_hp' => [
                'required',
                'string',
                'min:10',
                'max:15',
                'regex:/^(08|628)[0-9]{7,}$/'
            ],
            'password' => 'nullable|min:6'
        ], [
            'no_hp.regex' => 'Nomor WA harus diawali 08 atau 628 dan hanya berisi angka.',
        ]);

        // Normalisasi nomor sebelum dicek dan simpan
        $phone = $this->normalizePhone($request->no_hp);

        // Cegah nomor sama tapi beda format
        if ($phone !== $wali->no_hp) {
            $exists = \App\Models\WaliPpdb::where('no_hp', $phone)->exists();
            if ($exists) {
                return back()->withErrors([
                    'no_hp' => 'Nomor WhatsApp sudah terdaftar.',
                ])->withInput();
            }
        }

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $phone, // nomor WA sudah dinormalisasi
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $wali->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Normalisasi nomor WA → semua jadi 628xxxxxxxxxx
    private function normalizePhone($number)
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }

        return $number;
    }
}
