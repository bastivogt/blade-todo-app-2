<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('todos.index');
});



// login and registration routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('register', [AuthController::class, 'register'])->name('register');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('todos', TodoController::class);
    Route::patch('todos/{todo}/toggle-completed', [TodoController::class, 'toggleCompleted'])->name('todos.toggle-completed');

    Route::get('user/profile', [UserController::class, 'showProfileForm'])->name('user.profile');
    Route::post('user/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('user/profile/password', [UserController::class, 'showPasswordForm'])->name('user.profile.password');
    Route::post('user/profile/password', [UserController::class, 'updatePassword'])->name('user.profile.password.update');
});

