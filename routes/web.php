<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('courses.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- Search/data routes MUST come before resource routes ---
    Route::get('courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // --- Resource routes (authenticated) ---
    Route::resource('courses',  CourseController::class);
    Route::resource('students', StudentController::class);
}); 