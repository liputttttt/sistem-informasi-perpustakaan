<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->hak_akses === 'admin') {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses.');
    }
}
