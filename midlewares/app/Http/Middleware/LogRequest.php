<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;  // <-- import Log facade

class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        // Proses request terlebih dahulu
        $response = $next($request);

        // Setelah response dibuat, catat ke log
        Log::channel('stack')->info('Request Logged', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => $response->getStatusCode(),
            'ip' => $request->ip(),
        ]);

        return $response;
    }
}
