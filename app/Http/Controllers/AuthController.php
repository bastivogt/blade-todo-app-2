<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }   

    public function login(Request $request)
    {
        // Handle login logic here
    }

    public function register(Request $request)
    {
        // Handle registration logic here
    }

    public function logout(Request $request)
    {
        // Handle logout logic here
    }
}
