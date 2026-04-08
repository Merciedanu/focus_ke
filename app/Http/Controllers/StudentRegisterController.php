<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Campus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StudentRegisterController extends Controller
{
    public function showForm()
    {
        $campuses = Campus::where('is_active', true)->orderBy('name')->get();
        return view('auth.register-student', compact('campuses'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|string|max:20',
            'campus_id' => 'required|exists:campuses,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'campus_id' => $request->campus_id,
            'password' => Hash::make($request->password),
            'user_type' => 'student',
            'registration_number' => $this->generateRegistrationNumber(),
            'is_active' => true,
        ]);

        // Auto login after registration
        Auth::login($user);

        return redirect()->route('student.dashboard')
            ->with('success', 'Welcome to FOCUS Kenya! Your account has been created successfully.');
    }

    private function generateRegistrationNumber()
    {
        $year = date('Y');
        $lastUser = User::where('user_type', 'student')
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastUser ? intval(substr($lastUser->registration_number, -4)) + 1 : 1;

        return 'FOCUS/' . $year . '/' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
