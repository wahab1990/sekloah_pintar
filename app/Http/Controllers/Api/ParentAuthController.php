<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WaliSantri;
use Illuminate\Support\Facades\Hash;

class ParentAuthController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'login'    => 'required|string',   // bisa email atau no_hp
        'password' => 'required|string',
    ]);

    $loginInput = $request->login;

    // Cari berdasarkan email ATAU no_hp
    $parent = WaliSantri::where('email', $loginInput)
        ->orWhere('no_hp', $loginInput)
        ->first();

    if (!$parent || !Hash::check($request->password, $parent->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email / No HP atau Password salah',
        ], 401);
    }

    $token = $parent->createToken('parent-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'data' => $parent->load('student'),
        'token' => $token,
    ]);
}

}
