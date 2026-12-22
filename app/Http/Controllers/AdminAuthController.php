<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->attempt($credentials)) {
            return back()
                ->withErrors(['phone' => 'The phone number or password is incorrect.'])
                ->onlyInput('phone');
        }

        if (Auth::guard('web')->user()->role !== 'admin') {
            $this->endSession($request);

            return redirect()->route('admin.login')
                ->withErrors(['phone' => 'This account does not have administrator access.'])
                ->withInput($request->only('phone'));
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $this->endSession($request);

        return redirect()->route('admin.login');
    }

    private function endSession(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
