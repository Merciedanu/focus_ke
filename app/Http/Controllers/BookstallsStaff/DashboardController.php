<?php

namespace App\Http\Controllers\BookstallsStaff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookstallsStaffDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('bookstalls-staff.dashboard', compact('user'));
    }
}
