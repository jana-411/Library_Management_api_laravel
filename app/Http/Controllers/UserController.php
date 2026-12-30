<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Mail\VerifyMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();

        $otp = random_int(100000, 999999);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);
        
        Mail::to($user->email)->send(new VerifyMail($user->otp_code));

        return response()->json([
            'message' => 'Account created successfully. Please verify your email.',
            'email' => $user->email,
        ], 201);
    }
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('phone', 'password')))
            return response()->json(['message' => 'invalid phone or password'], 401);

        $user = User::where('phone', $request->phone)->firstOrFail();

        if ($user->email_verified_at == null) {
            Auth::logout();

            return response()->json([
                'message' => 'Please verify your email before logging in.'
            ], 403);
        }
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'login successfuly',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ],
            'token' => $token
        ], 200);
    }
    public function logout()
    {
        Auth::user()->currentAccessToken()->delete();
        return response()->json(['message' => 'logout successfuly'], 200);
    }
    public function index()
    {
        $users = User::with('profile')->get();
        return response()->json($users, 200);
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        if ($user->email_verified_at != null) {
            return response()->json([
                'message' => 'Email already verified'
            ], 400);
        }

        if ($user->otp_code != $request->otp_code) {
            return response()->json([
                'message' => 'Invalid OTP code'
            ], 400);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return response()->json([
                'message' => 'OTP code has expired'
            ], 400);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Email verified successfully',
            'token' => $token
        ], 200);
    }


    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        if ($user->email_verified_at != null) {
            return response()->json([
                'message' => 'Email already verified'
            ], 400);
        }

        $otp = random_int(100000, 999999);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($user->email)->send(new VerifyMail($otp));

        return response()->json([
            'message' => 'A new verification code has been sent to your email.'
        ], 200);
    }
}
