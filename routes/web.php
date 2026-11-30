<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::resource('students', StudentController::class)->only(['index']);
    Route::resource('courses', CourseController::class)->only(['index']);

    Route::middleware('can:manage-records')->group(function () {
        Route::resource('students', StudentController::class)->only(['create', 'store', 'destroy']);
        Route::resource('courses', CourseController::class)->only(['create', 'store', 'destroy']);
    });

    Route::resource('students', StudentController::class)->only(['show']);
    Route::resource('courses', CourseController::class)->only(['show']);
});
