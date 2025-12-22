<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if ($request->is('kantin') || $request->is('kantin/*')) {
                return route('kantin.login');
            }
            if ($request->is('siswa') || $request->is('siswa/*')) {
                return route('siswa.login');
            }
            if (!$request->expectsJson()) {
                return route('ortu.login'); // bukan route('login')
            }
            if ($request->is('guru') || $request->is('guru/*')) {
                return route('guru.login'); // 🔥 tambahan ini
            }

            return route('admin/login'); // fallback admin
        }
    }
}
