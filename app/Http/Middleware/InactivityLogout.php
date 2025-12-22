<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class InactivityLogout
{
    public function handle($request, Closure $next)
    {
        // Timeout (detik) — bisa diubah di .env: SESSION_TIMEOUT=1800
        $timeout = (int) env('SESSION_TIMEOUT', 3600);

        // Daftar guard yang dipantau
        $guards = ['siswa', 'kantin', 'ortu', 'guru','web']; // 'web' = admin/Filament

        // Mapping guard -> nama route login
        $loginRoutes = [
            'siswa'  => 'siswa.login',
            'kantin' => 'kantin.login',
            'ortu'   => 'ortu.login',
            'guru'   => 'guru.login',
            'web'    => 'filament.admin.auth.login', // Filament
        ];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $sessionKey   = "lastActivityTime_{$guard}";
                $lastActivity = Session::get($sessionKey);

                // Cek timeout
                if ($lastActivity && (time() - $lastActivity) > $timeout) {
                    Auth::guard($guard)->logout();
                    Session::forget($sessionKey);

                    // Flag untuk SweetAlert di halaman login
                    Session::flash('session_expired', true);

                    // Tentukan nama route login (jika ada)
                    $loginRouteName = isset($loginRoutes[$guard]) ? $loginRoutes[$guard] : null;

                    // Redirect aman: kalau route ada, pakai ->route(), kalau tidak, pakai URL '/'
                    if ($loginRouteName && app('router')->has($loginRouteName)) {
                        return redirect()->route($loginRouteName);
                    }

                    return redirect('/')->withErrors([
                        'session_expired' => '⏱️ Sesi kamu telah berakhir, silakan login kembali.',
                    ]);
                }

                // Update waktu aktivitas terakhir
                Session::put($sessionKey, time());
            }
        }

        return $next($request);
    }
}
