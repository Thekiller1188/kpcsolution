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
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Allow both admin and superadmin roles
        if (!in_array(auth()->user()->role, ['admin', 'superadmin'])) {
            return redirect()->route('dashboard'); // Redirect customers to their dashboard
        }

        return $next($request);
    }
}
