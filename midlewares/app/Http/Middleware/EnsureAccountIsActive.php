<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->status === 'suspended') {
            auth()->logout();
            return redirect('/login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }
        return $next($request);
    }
}