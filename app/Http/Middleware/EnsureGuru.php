<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isGuru()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk akun guru.');
        }

        return $next($request);
    }
}
