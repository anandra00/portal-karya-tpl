<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Hanya kirim HSTS pada koneksi HTTPS / produksi
        if ($request->isSecure() || config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $localDev = config('app.env') === 'local'
            ? ' http://127.0.0.1:5173 http://localhost:5173 ws://127.0.0.1:5173 ws://localhost:5173'
            : '';
        $localHttp = config('app.env') === 'local'
            ? ' http://127.0.0.1:5173 http://localhost:5173'
            : '';

        // Seluruh font, CSS, ikon, Alpine, Chart.js, dan SweetAlert2 kini dibundle lokal.
        // 'unsafe-eval' tetap diperlukan oleh ekspresi dinamis Alpine.js build standar.
        $csp = "default-src 'self';"
            . " script-src 'self' 'unsafe-inline' 'unsafe-eval'{$localHttp};"
            . " style-src 'self' 'unsafe-inline'{$localHttp};"
            . " font-src 'self' data:;"
            . " img-src 'self' data: blob:{$localHttp};"
            . " media-src 'self';"
            . " connect-src 'self'{$localDev};"
            . " object-src 'none';"
            . " frame-ancestors 'none';"
            . " form-action 'self';"
            . " base-uri 'self';";

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
