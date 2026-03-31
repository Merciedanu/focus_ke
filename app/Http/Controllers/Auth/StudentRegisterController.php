<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Campus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class StudentRegisterController extends Controller
{
    /**
     * Show the student registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        // Get all campuses with their regions for the dropdown
        $campuses = Campus::where('is_active', true)
            ->with('region')
            ->orderBy('region_id')
            ->orderBy('name')
            ->get();

        return view('auth.register-student', compact('campuses'));
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|string|max:20',
            'campus_id' => 'required|exists:campuses,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Generate registration number
        $registrationNumber = 'STU' . date('Y') . str_pad(User::where('user_type', 'student')->count() + 1, 5, '0', STR_PAD_LEFT);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'campus_id' => $request->campus_id,
            'password' => Hash::make($request->password),
            'user_type' => 'student',
            'registration_number' => $registrationNumber,
            'is_active' => true,
        ]);

        // Assign role
        $user->assignRole('student');

        // Trigger the registered event to send verification email
        event(new Registered($user));

        // Redirect to login with success message
        return redirect('/login')->with('success', 'Registration successful! Please verify your email address to continue.');
    }
}
