<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssociateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->user_type === 'associate') {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Access denied. Associate access only.');
    }
}
