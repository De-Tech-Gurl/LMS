<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

require __DIR__.'/auth.php';



// Home Page
Route::get('/', [CourseController::class, 'home'])->name('home');

// Courses Listing
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

// Single Course Page
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');

// Enrollment (requires login)
Route::middleware('auth')->get('/courses/{id}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');

