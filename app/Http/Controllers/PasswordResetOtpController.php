<?php

namespace App\Http\Controllers;

use App\Mail\VerifyMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\PasswordResetOtp;


class PasswordResetOtpController extends Controller
{
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = random_int(100000, 999999);

        $user->passwordResetOtp()->updateOrCreate(
            [],
            [
                'otp_code' => Hash::make($otp),
                'otp_expires_at' => now()->addMinutes(5),
                'reset_token' => null,
                'reset_token_expires_at' => null
            ]
        );

        Mail::to($user->email)->send(new VerifyMail($otp));

        return response()->json([
            'message' => 'OTP sent successfully'
        ], 200);
    }
    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

        $reset = $user->passwordResetOtp;

        if (!$reset || !Hash::check($request->otp, $reset->otp_code)) {
            return response()->json([
                'message' => 'Invalid OTP'
            ], 400);
        }

        if (now()->greaterThan($reset->otp_expires_at)) {
            return response()->json([
                'message' => 'OTP has expired'
            ], 400);
        }

        $token = bin2hex(random_bytes(32));

        $reset->update([
            'reset_token' => $token,
            'reset_token_expires_at' => now()->addMinutes(10),
            'otp_code' => null,
            'otp_expires_at' => null
        ]);

        return response()->json([
            'message' => 'OTP verified successfully',
            'reset_token' => $token
        ]);
    }
    public function resetPassword(Request $request)
    {
        $request->validate([
            'reset_token' => 'required|string',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $reset = PasswordResetOtp::where('reset_token', $request->reset_token)
            ->where('reset_token_expires_at', '>', now())
            ->first();

        if (!$reset) {
            return response()->json([
                'message' => 'Invalid or expired reset token'
            ], 400);
        }

        $user = $reset->user;

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        $reset->delete();

        return response()->json([
            'message' => 'Password reset successfully'
        ], 200);
    }
}
