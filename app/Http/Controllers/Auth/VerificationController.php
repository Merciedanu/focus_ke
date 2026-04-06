<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class VerificationController extends Controller
{
    /**
     * Show the email verification notice page.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        return view('auth.verify-email');
    }

    /**
     * Handle email verification via signed URL.
     *
     * @param  \Illuminate\Foundation\Auth\EmailVerificationRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        // Fulfill the verification request (validates, updates DB, fires Verified event)
        $request->fulfill();

        // This sets email_verified_at to current timestamp
        // Redirect to success page after verification
        return redirect()->route('verification.success')
            ->with('success', 'Email verified successfully! Please login to continue.');
    }

    /**
     * Resend the email verification notification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('success', 'Your email is already verified!');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'A fresh verification link has been sent to your email address.');
    }

    /**
     * Show the email verification success page.
     *
     * @return \Illuminate\View\View
     */
    public function success()
    {
        return view('auth.verify-success');
    }
}
