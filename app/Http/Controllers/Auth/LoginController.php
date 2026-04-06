<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'remember' => 'nullable|boolean'
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember') && $request->remember == '1';

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if account is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is deactivated.',
                ]);
            }

            // REMOVED: Email verification check - no longer needed
            // All users are auto-verified on registration

            // Redirect based on role
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    protected function redirectBasedOnRole($user)
    {
        $role = strtolower(trim($user->user_type));

        $dashboards = [
            'student' => '/student/dashboard',
            'associate' => '/associate/dashboard',
            'stem' => '/stem/dashboard',
            'cmf' => '/cmf/dashboard',
            'tatua_staff' => '/tatua/dashboard',
            'bookstalls_staff' => '/bookstalls/dashboard',
            'admin' => '/admin/dashboard',
            'super_admin' => '/admin/dashboard',
        ];

        $redirectTo = $dashboards[$role] ?? '/';

        // Add a success message
        session()->flash('success', 'Welcome back, ' . $user->first_name . '!');

        return redirect()->intended($redirectTo);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }
}
