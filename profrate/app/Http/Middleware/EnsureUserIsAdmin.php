<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $this->withNoStoreHeaders(
                redirect()->route('admin.login')->withHeaders([
                    'Pragma' => 'no-cache',
                ])
            );
        }

        if (Auth::user()->role !== 'admin') {
            $response = response()->view('errors.404', [], 404);
            $response->headers->set('Pragma', 'no-cache');

            return $this->withNoStoreHeaders($response);
        }

        $now = now()->timestamp;
        $lastActivity = (int) $request->session()->get('admin_last_activity', $now);
        if ($now - $lastActivity >= 1800) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->withNoStoreHeaders(
                redirect()->route('admin.login')->with('error', 'Your admin session expired. Please sign in again.')
                    ->withHeaders([
                        'Pragma' => 'no-cache',
                    ])
            );
        }

        $request->session()->put('admin_last_activity', $now);

        $response = $next($request);
        $response->headers->set('Pragma', 'no-cache');

        return $this->withNoStoreHeaders($response);
    }

    private function withNoStoreHeaders(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

        $headers = new \ReflectionProperty($response->headers, 'headers');
        $headers->setAccessible(true);
        $headerValues = $headers->getValue($response->headers);
        $headerValues['cache-control'] = ['no-store, no-cache, must-revalidate, max-age=0'];
        $headers->setValue($response->headers, $headerValues);

        $cacheControl = new \ReflectionProperty($response->headers, 'cacheControl');
        $cacheControl->setAccessible(true);
        $cacheControl->setValue($response->headers, [
            'no-store' => true,
            'no-cache' => true,
            'must-revalidate' => true,
            'max-age' => 0,
        ]);

        $headerNames = new \ReflectionProperty($response->headers, 'headerNames');
        $headerNames->setAccessible(true);
        $existingHeaderNames = $headerNames->getValue($response->headers);
        $existingHeaderNames['cache-control'] = 'Cache-Control';
        $headerNames->setValue($response->headers, $existingHeaderNames);

        return $response;
    }
}
