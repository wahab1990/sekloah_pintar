<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MemberAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! session()->has('pelanggan_id')) {
            return redirect('/masuk');
        }

        return $next($request);
    }
}
