<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function showProfileForm()
    {
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        // Handle profile update logic here
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.Auth::user()->id,
        ]);
        Auth::user()->update($validated);

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully');
    }

    public function showPasswordForm()
    {
        $user = Auth::user();

        return view('user.edit-password', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => $validated['new_password'],
        ]);

        return redirect()->route('user.profile.password')->with('success', 'Password updated successfully');
    }
}
