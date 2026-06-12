<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SessionStabilityMiddleware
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
        // Regenerate session ID periodically for security (every 30 requests or on auth)
        if ($request->session()->has('request_count')) {
            $requestCount = $request->session()->get('request_count', 0);
            $request->session()->put('request_count', $requestCount + 1);
            
            // Regenerate session every 30 requests to prevent session fixation
            if ($requestCount % 30 === 0) {
                $request->session()->regenerate();
            }
        } else {
            $request->session()->put('request_count', 1);
        }

        // Store client fingerprint to detect multi-tab scenarios
        $fingerprint = $this->getClientFingerprint($request);
        $storedFingerprint = $request->session()->get('client_fingerprint');

        if ($storedFingerprint === null) {
            // First time - store the fingerprint
            $request->session()->put('client_fingerprint', $fingerprint);
        } elseif ($storedFingerprint !== $fingerprint && $request->user()) {
            // Different fingerprint detected (likely new tab/window) but user is authenticated
            // This is allowed - browser tabs share cookies by default
            // Log this for monitoring purposes
            \Log::info('Session accessed from different fingerprint', [
                'user_id' => $request->user()->id ?? null,
                'url' => $request->path(),
                'timestamp' => now(),
            ]);
        }

        // Prevent session expiration on browser refresh by updating last activity
        if ($request->user()) {
            $request->session()->put('last_activity', time());
        }

        $response = $next($request);

        // Set session cookie headers for proper caching behavior
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }

    /**
     * Generate a fingerprint of the client to detect new sessions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function getClientFingerprint(Request $request): string
    {
        // Create a fingerprint from User-Agent and Accept-Language headers
        // This helps detect if a request is from the same browser instance
        $userAgent = $request->header('User-Agent', '');
        $language = $request->header('Accept-Language', '');
        $ip = $request->ip();

        return hash('sha256', $userAgent . '|' . $language . '|' . $ip);
    }
}
