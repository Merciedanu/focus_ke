<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BookstallsStaffMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->user_type === 'bookstalls_staff') {
            return $next($request);
        }

        if (Auth::check()) {
            return redirect('/dashboard')->with('error', 'Access denied. Bookstalls Staff access required.');
        }

        return redirect('/login')->with('error', 'Please login to continue.');
    }
}
