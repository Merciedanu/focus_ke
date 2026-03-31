<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'nullable|boolean'
        ]);

        $credentials = $request->only('email', 'password');

        // Handle remember me - FIXED
        $remember = $request->has('remember') && $request->remember == '1';

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => 'Your account is deactivated. Please contact administrator.',
                ]);
            }

            // Check if email is verified for students and associates
            if (in_array($user->user_type, ['student', 'associate']) && !$user->hasVerifiedEmail()) {
                Auth::logout();
                return redirect()->route('verification.notice')
                    ->with('error', 'Please verify your email address first. Check your inbox for the verification link.');
            }

            // Redirect based on user type
            return $this->redirectBasedOnRole($user);
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Redirect users based on their role.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectBasedOnRole($user)
    {
        switch ($user->user_type) {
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
            case 'admin':
            case 'super_admin':
                return redirect()->intended('/admin/dashboard');
            default:
                return redirect('/');
        }
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
