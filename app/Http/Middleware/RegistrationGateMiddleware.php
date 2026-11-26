<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrationGateMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $registrationClosed = filter_var(env('REGISTRATION_CLOSED', false), FILTER_VALIDATE_BOOLEAN);
        if ($registrationClosed) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Registration portal is closed for this event.'
                ], 403);
            }

            return response()->view('registration.closed');
        }

        return $next($request);
    }
}
