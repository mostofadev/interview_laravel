<?php

use App\Http\Controllers\AdminCourseController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['notAuth'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    });
    Route::post('/login', [authController::class, 'login'])->name('login');
    Route::post('/register', [authController::class, 'register'])->name('register');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register.view');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [authController::class, 'logout'])->name('logout');

    Route::middleware(['Role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::resource('/admin/courses', AdminCourseController::class);
        Route::resource('/admin/book',BookController::class);
    });

    Route::middleware(['Role:user'])->group(function () {
        Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    });
});

