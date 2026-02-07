<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SalesUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip middleware for login routes to prevent redirect loops
        if ($request->is('sales/login') || $request->is('sales/auth/*')) {
            return $next($request);
        }
        
        $user = Auth::guard('sales')->user();
        
        if (!$user || !$user->hasRole('User')) {
            return redirect()->route('filament.sales.auth.login')
                ->withErrors(['email' => 'Access denied. Only sales users can access this panel.']);
        }
        
        return $next($request);
    }
}
