<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorityLevelMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$levels)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Allow if user has required or higher authority level
        if (!in_array($user->authority_level, $levels)) {
            abort(403, 'Unauthorized');
        }
    
        return $next($request);
    }
}
