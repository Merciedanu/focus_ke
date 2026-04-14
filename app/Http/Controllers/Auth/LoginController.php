<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // If already logged in, redirect to dashboard
        if (Auth::check()) {
            $user = Auth::user();
            return redirect($this->redirectTo());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Role-based redirect
            return redirect($this->redirectTo());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    protected function redirectTo()
    {
        $user = Auth::user();

        $routes = [
            'admin' => '/admin/dashboard',
            'super_admin' => '/admin/dashboard',
            'student' => '/student/dashboard',
            'associate' => '/associate/dashboard',
            'stem' => '/stem/dashboard',
            'cmf' => '/cmf/dashboard',
            'tatua_staff' => '/tatua/dashboard',
            'bookstalls_staff' => '/bookstalls/dashboard',
        ];

        return $routes[$user->user_type] ?? '/dashboard';
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
