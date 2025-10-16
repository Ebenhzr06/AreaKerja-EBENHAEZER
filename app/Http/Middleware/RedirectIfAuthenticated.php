<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();

                // Redirect berdasarkan role
                if ($user->role === 'Admin') {
                    return redirect()->route('dashboard.admin');
                } elseif ($user->role === 'Nonuser') {
                    return redirect()->route('dashboard.nonuser');
                }

                return redirect()->route('dashboard.guest');
            }
        }

        return $next($request);
    }
}
