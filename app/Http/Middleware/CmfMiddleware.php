<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CmfMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->user_type === 'cmf') {
            return $next($request);
        }

        if (Auth::check()) {
            return redirect('/dashboard')->with('error', 'Access denied. CMF access required.');
        }

        return redirect('/login')->with('error', 'Please login to continue.');
    }
}
