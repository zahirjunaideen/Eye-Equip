<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordChangeOtpMail;
use App\Models\PasswordChangeOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    /**
     * Step 1: Handle password update request and send OTP.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = $request->user();

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Store OTP and hashed new password temporarily
        PasswordChangeOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp' => $otp,
                'new_password' => Hash::make($validated['password']),
                'expires_at' => now()->addMinutes(5),
            ]
        );

        // Send OTP email
        Mail::to($user->email)->send(new PasswordChangeOtpMail($otp));

        // Redirect to OTP confirmation form
        return redirect()->route('password.confirm-otp')->with('status', 'otp-sent');
    }

    /**
     * Step 2: Show OTP confirmation form.
     */
    public function showOtpForm()
    {
        return view('auth.confirm-otp');     
    }

    /**
     * Step 3: Confirm OTP and finalize password update.
     */
    public function confirmOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        $otpRecord = PasswordChangeOtp::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord || $otpRecord->otp !== $request->otp) {
            throw ValidationException::withMessages([
                'otp' => __('The provided OTP is invalid or expired.'),
            ]);
        }

        // Update password
        $user->update([
            'password' => $otpRecord->new_password,
        ]);

        // Delete OTP record
        $otpRecord->delete();

        return redirect()->route('profile.edit')->with('status', 'password-updated');
    }
}
