<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Ambil data bahasa dari session, jika tidak ada, gunakan default 'en'
        $locale = Session::get('locale', 'en');
        
        // Set locale aplikasi berdasarkan session
        App::setLocale($locale);
        
        return $next($request);
    }
}