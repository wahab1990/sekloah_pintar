<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('guru')->check()) {
            return $next($request);
        }

        if (Auth::guard('siswa')->check()) {
            return $next($request);
        }

        // Deteksi route /guru atau /siswa
        if ($request->is('guru/*')) {
            return redirect()->route('guru.login')
                ->withErrors(['login' => 'Silakan login terlebih dahulu']);
        }

        if ($request->is('siswa/*')) {
            return redirect()->route('siswa.login')
                ->withErrors(['login' => 'Silakan login terlebih dahulu']);
        }

        // Default fallback
        return redirect()->route('siswa.login')
            ->withErrors(['login' => 'Silakan login terlebih dahulu']);
    }
}
