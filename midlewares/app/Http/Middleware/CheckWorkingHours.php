<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon; // <-- import Carbon for date/time handling

class CheckWorkingHours
{
    public function handle(Request $request, Closure $next)
    {
        // Set timezone ke WIB (Asia/Jakarta)
        $now = Carbon::now('Asia/Jakarta');
        
        // Ambil hari (1 = Senin, 7 = Minggu)
        $dayOfWeek = $now->dayOfWeek;
        $hour = $now->hour;

        // Jam kerja: Senin-Jumat (dayOfWeek 1 sampai 5) dan jam 08:00 - 17:00
        $isWorkingDay = ($dayOfWeek >= 1 && $dayOfWeek <= 5);
        $isWorkingHour = ($hour >= 8 && $hour < 17); // sampai jam 17:00 (belum termasuk 17:00)

        if (!$isWorkingDay || !$isWorkingHour) {
            // Redirect ke halaman informasi dengan pesan
            return redirect('/out-of-hours')->with('message', 'Akses hanya pada jam kerja (Senin-Jumat, 08:00-17:00 WIB).');
        }

        return $next($request);
    }
}
