<?php

namespace App\Http\Controllers;

use App\Models\User;
class AdminUsersController extends Controller
{
     public function users()
    {
        $users = User::with('profile')->get();

        return view('admin.users.index', compact('users'));
    }
}
