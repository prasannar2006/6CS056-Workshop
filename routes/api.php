<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Middleware\EnsureTrainingApiToken;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureTrainingApiToken::class)->group(function () {
    Route::apiResource('students', StudentController::class);
    Route::apiResource('courses', CourseController::class);

    Route::get('students/{student}/courses', [EnrollmentController::class, 'index']);
    Route::post('students/{student}/courses/{course}', [EnrollmentController::class, 'store']);
    Route::delete('students/{student}/courses/{course}', [EnrollmentController::class, 'destroy']);
});
