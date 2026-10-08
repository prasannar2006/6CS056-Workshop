<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;

Route::redirect('/', '/students')->name('home');
Route::middleware('auth')->group(function () {
    Route::view('devices', 'devices')->name('devices.index');
    Route::resource('students', StudentController::class);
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
