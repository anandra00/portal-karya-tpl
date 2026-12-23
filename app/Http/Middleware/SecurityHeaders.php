<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        if (function_exists('header_remove') && !headers_sent()) {
            header_remove('X-Powered-By');
        }

        $isLegacyInlineRoute = $request->is('admin', 'admin/*', 'api/documentation', 'api/documentation/*', 'docs', 'docs/*');
        $nonce = null;

        if (!$isLegacyInlineRoute) {
            $nonce = base64_encode(random_bytes(16));
            Vite::useCspNonce($nonce);
            View::share('cspNonce', $nonce);
        } else {
            View::share('cspNonce', null);
        }

        $response = $next($request);

        $response->headers->remove('X-Powered-By');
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

        // Rute publik memakai nonce CSP per-request (tanpa 'unsafe-inline' pada script-src).
        // 'unsafe-eval' sementara diperlukan oleh ekspresi dinamis Alpine.js build standar.
        $scriptSrc = $nonce !== null
            ? "'self' 'nonce-{$nonce}' 'unsafe-eval'{$localHttp}"
            : "'self' 'unsafe-inline' 'unsafe-eval'{$localHttp}";

        $csp = "default-src 'self';"
            . " script-src {$scriptSrc};"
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
