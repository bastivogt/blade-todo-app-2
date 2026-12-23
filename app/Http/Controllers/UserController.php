<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showProfileForm()
    {
        return view('user.profile');
    }

    public function updateProfile(Request $request)
    {
        // Handle profile update logic here
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::user()->id,
        ]);
        Auth::user()->update($validated);
        return redirect()->route('user.profile')->with('success', 'Profile updated successfully');
    }


    public function showPasswordForm()
    {
        return view('user.edit-password');
    }

    public function updatePassword(Request $request)
    {
        // Handle password update logic here
    }
}
