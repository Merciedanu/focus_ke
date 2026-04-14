<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TatuaStaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        if ($user->user_type === 'tatua_staff') {
            return $next($request);
        }

        // Redirect other user types to their dashboards
        if ($user->user_type === 'admin' || $user->user_type === 'super_admin') {
            return redirect('/admin/dashboard');
        }
        if ($user->user_type === 'student') {
            return redirect('/student/dashboard');
        }
        if ($user->user_type === 'associate') {
            return redirect('/associate/dashboard');
        }
        if ($user->user_type === 'stem') {
            return redirect('/stem/dashboard');
        }
        if ($user->user_type === 'cmf') {
            return redirect('/cmf/dashboard');
        }
        if ($user->user_type === 'bookstalls_staff') {
            return redirect('/bookstalls/dashboard');
        }

        return redirect('/login');
    }
}
