<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(RegisterUserRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json($user, 201);
    }
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|integer',
            'password' => 'required|integer'
        ]);
        if (!Auth::attempt($request->only('phone', 'password')))
            return response()->json(['message' => 'invalid phone or password'], 401);

        $user = User::where('phone', $request->phone)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'login successfuly',
            'user' => $user,
            'token' => $token
        ], 200);
    }
    public function logout()
    {
        Auth::user()->currentAccessToken()->delete();
        return response()->json(['message' => 'logout successfuly'], 200);
    }
    public function index (){
        $users=User::with('profile')->get();
        return response()->json($users, 200);
    }

}
