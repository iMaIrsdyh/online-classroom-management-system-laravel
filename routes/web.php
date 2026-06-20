<?php

use App\Http\Controllers\NIM2411533018AssignmentController;
use App\Http\Controllers\NIM2411533018CourseController;
use App\Http\Controllers\NIM2411533018DashboardController;
use App\Http\Controllers\NIM2411533018EnrollmentController;
use App\Http\Controllers\NIM2411533018ProfileController;
use App\Http\Controllers\NIM2411533018SubmissionController;
use App\Http\Controllers\NIM2411533018UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [NIM2411533018DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [NIM2411533018ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [NIM2411533018ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [NIM2411533018ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'checkrole:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [NIM2411533018DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::resource('users', NIM2411533018UserController::class)->except(['show', 'edit', 'update']);
        Route::resource('courses', NIM2411533018CourseController::class);
        Route::resource('assignments', NIM2411533018AssignmentController::class);
        Route::resource('submissions', NIM2411533018SubmissionController::class)->only(['index', 'show', 'edit', 'update']);
    });

Route::middleware(['auth', 'checkrole:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('dashboard', [NIM2411533018DashboardController::class, 'guruDashboard'])->name('dashboard');
        Route::resource('courses', NIM2411533018CourseController::class);
        Route::resource('assignments', NIM2411533018AssignmentController::class);
        Route::resource('submissions', NIM2411533018SubmissionController::class)->only(['index', 'show', 'edit', 'update']);
    });

Route::middleware(['auth', 'checkrole:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('dashboard', [NIM2411533018DashboardController::class, 'siswaDashboard'])->name('dashboard');
        Route::get('enrollments', [NIM2411533018EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::post('enrollments', [NIM2411533018EnrollmentController::class, 'store'])->name('enrollments.store');
        Route::delete('enrollments/{enrollment}', [NIM2411533018EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
        Route::resource('submissions', NIM2411533018SubmissionController::class)->only(['index', 'create', 'store']);
    });

require __DIR__.'/auth.php';
