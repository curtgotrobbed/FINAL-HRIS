<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * This middleware checks whether the authenticated user
     * has the required role before allowing access to a route.
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if:
        // 1. There is no authenticated user (not logged in), OR
        // 2. The user's role does not match the required role
        if (! $request->user() || $request->user()->role !== $role) {
        abort(403, 'Unauthorized action.');
        }

        // User is authenticated and has the correct role,
        //so allow the request to continue to the next step
        return $next($request);
    }
}
