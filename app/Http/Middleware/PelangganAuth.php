<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PelangganAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('pelanggan_id')) {
            return redirect()->route('member.login')->with('error', 'Silakan login dulu.');
        }
        return $next($request);
    }
}
