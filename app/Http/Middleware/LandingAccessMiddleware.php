<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LandingAccessMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $accessKey = env('LANDING_ACCESS_KEY');

        if (empty($accessKey) || !hash_equals($accessKey, (string) $request->query('key'))) {
            abort(404);
        }

        return $next($request);
    }
}
