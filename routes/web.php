<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// login and registration routes
Route::get('login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::get('register', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');


Route::resource('todos', \App\Http\Controllers\TodoController::class);
