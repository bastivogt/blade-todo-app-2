<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('todos.index');
});



// login and registration routes
Route::get('login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::get('register', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');

Route::middleware('auth')->group(function () {
    Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::resource('todos', \App\Http\Controllers\TodoController::class);
});

