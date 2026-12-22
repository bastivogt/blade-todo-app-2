<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showProfileForm()
    {
        return view('user.profile');
    }

    public function updateProfile(Request $request)
    {
        // Handle profile update logic here
    }


    public function showEditPasswordForm()
    {
        return view('user.edit-password');
    }

    public function updatePassword(Request $request)
    {
        // Handle password update logic here
    }
}
