<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only optimize HTML responses
        if ($response->headers->get('Content-Type') === 'text/html; charset=UTF-8') {
            // Add cache control headers for static pages (tidak untuk form pages)
            if (!$request->is('*/create', '*/edit', '*/delete', '*/store', '*/update')) {
                $response->headers->set('Cache-Control', 'public, max-age=120, s-maxage=300');
            }

            // Add compression hint
            $response->headers->set('Vary', 'Accept-Encoding');

            // Disable heavy HTML minification - let gzip handle it
            // Heavy regex operations can slow down response time
        }

        return $response;
    }
}
