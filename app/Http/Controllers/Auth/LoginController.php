<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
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
            switch ($user->user_type) {
                case 'admin':
                case 'super_admin':
                    return redirect()->intended('/admin/dashboard');
                case 'student':
                    return redirect()->intended('/student/dashboard');
                case 'associate':
                    return redirect()->intended('/associate/dashboard');
                case 'stem':
                    return redirect()->intended('/stem/dashboard');
                case 'cmf':
                    return redirect()->intended('/cmf/dashboard');
                case 'tatua_staff':
                    return redirect()->intended('/tatua/dashboard');
                case 'bookstalls_staff':
                    return redirect()->intended('/bookstalls/dashboard');
                default:
                    return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
