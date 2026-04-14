<?php

namespace App\Http\Controllers\BookstallsStaff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;  // ← ADD THIS LINE

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('bookstalls-staff.profile', compact('user'));
    }

    public function update(Request $request)  // ← Now Request is imported
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->route('bookstalls.profile')->with('success', 'Profile updated successfully!');
    }

    public function uploadPicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profile_pictures', $filename, 'public');

            $user->profile_picture = 'storage/' . $path;
            $user->save();
        }

        return redirect()->route('bookstalls.profile')->with('success', 'Profile picture updated!');
    }
}
