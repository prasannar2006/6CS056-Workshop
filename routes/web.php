<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('students.index') : view('auth.login'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('devices', 'devices')->name('devices.index');
    Route::get('students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('students', StudentController::class);
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('courses', CourseController::class);
    Route::post('students/{student}/courses', [EnrollmentController::class, 'enrollStudent'])->name('students.courses.store');
    Route::delete('students/{student}/courses/{course}', [EnrollmentController::class, 'unenrollStudent'])->name('students.courses.destroy');
    Route::post('courses/{course}/students', [EnrollmentController::class, 'enrollCourse'])->name('courses.students.store');
    Route::delete('courses/{course}/students/{student}', [EnrollmentController::class, 'unenrollCourse'])->name('courses.students.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
