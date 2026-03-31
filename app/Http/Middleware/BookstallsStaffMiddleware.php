<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookstallsStaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->user_type === 'bookstalls_staff') {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Access denied. Bookstalls Staff access only.');
    }
}
