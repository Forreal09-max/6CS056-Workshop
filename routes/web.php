
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});