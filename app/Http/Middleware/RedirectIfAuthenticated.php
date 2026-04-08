<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();

                return match ($user->user_type) {
                    'admin', 'super_admin' => redirect('/admin/dashboard'),
                    'student' => redirect('/student/dashboard'),
                    'associate' => redirect('/associate/dashboard'),
                    'stem' => redirect('/stem/dashboard'),
                    'cmf' => redirect('/cmf/dashboard'),
                    'tatua_staff' => redirect('/tatua/dashboard'),
                    'bookstalls_staff' => redirect('/bookstalls/dashboard'),
                    default => redirect('/dashboard'),
                };
            }
        }

        return $next($request);
    }
}
