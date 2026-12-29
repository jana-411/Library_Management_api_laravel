<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
    $user = Auth::user();

    $profile = $user->profile;

    $data = $request->validated();

    // Remove image from data to handle file storage separately
    unset($data['image']);

    // Store the uploaded image
    if ($request->hasFile('image')) {

        // Delete old image if it exists
        if (
            $profile->image &&
            !str_starts_with($profile->image, '/tmp/') &&
            Storage::disk('public')->exists($profile->image)
        ) {
            Storage::disk('public')->delete($profile->image);
        }

        $data['image'] = $request->file('image')
            ->store('profiles', 'public');
    }

    $profile->update($data);

    return response()->json([
        'message' => 'Profile updated successfully',
        'profile' => $profile->fresh()
    ], 200);
}
}
