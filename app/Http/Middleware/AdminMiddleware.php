<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure there's an authenticated user and that their role is 'admin'
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
    
}
