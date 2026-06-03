<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah user sudah login dan memiliki role 'admin'
        if (auth()->user() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, hentikan akses dengan pesan error 403
        abort(403, 'Aksus hanya untuk admin.');
    }
}