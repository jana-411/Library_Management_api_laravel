<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

    public function showProfile()
    {
        $Profile = Auth::user()->profile()->with('user')->get();
        return response()->json($Profile, 200);
    }

    public function storeProfile(StoreProfileRequest $request)
    {
        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;
        $userData = User::findorfail($user_id);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('my photo', 'public');
            $validatedData['image'] = $path;
        }
        $profile = Profile::create($validatedData);
        return response()->json([
            'massege' => 'profile created succesfully',
            'profile' => $profile,
            'data OF user' => $userData
        ], 201);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $Profile = Auth::user()->profile;
        $Profile->update($request->validated());

        return response()->json([
            'massege' => 'profile updated',
            'profile' => $Profile
        ], 200);
    }




    // }
}
