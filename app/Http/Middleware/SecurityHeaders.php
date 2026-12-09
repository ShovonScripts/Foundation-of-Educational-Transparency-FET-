<?php

declare(strict_types=1);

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
        $nonce = base64_encode(random_bytes(16));
        View::share('cspNonce', $nonce);
        Vite::useCspNonce($nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        $permissions = [
            'camera' => '()',
            'microphone' => '()',
            'geolocation' => '()',
            'payment' => '()',
            'fullscreen' => '(self)',
        ];

        $response->headers->set('Permissions-Policy', implode(', ', array_map(
            fn ($feature, $allow) => "{$feature}={$allow}",
            array_keys($permissions),
            $permissions
        )));

        $viteDevUrl = 'http://localhost:5173';

        // CSP notes (intentional, accepted tradeoffs):
        //  - 'unsafe-eval' is required by Alpine.js's expression evaluator. Removing it
        //    would break all interactive components, so it is kept deliberately.
        //  - https://cdn.jsdelivr.net is allowlisted for trusted, pinned third-party
        //    frontend dependencies only. Review the allowlist if a new CDN is added.
        $cspDirectives = [
            'upgrade-insecure-requests',
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval' https://cdn.jsdelivr.net".(app()->isLocal() ? " {$viteDevUrl} 'unsafe-inline'" : ''),
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "img-src 'self' data: https:",
            "font-src 'self' https://fonts.gstatic.com",
            "connect-src 'self'".(app()->isLocal() ? " {$viteDevUrl} ws://localhost:5173" : ''),
            "frame-src 'self' https://www.youtube.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives));

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
