<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\ScholarshipController as StudentScholarshipController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class,    'showForm'])->name('login');
    Route::post('/login',    [LoginController::class,    'login']);
    Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/scholarships',                           [StudentScholarshipController::class, 'index'])->name('scholarships.index');
    Route::get('/scholarships/{scholarship}',             [StudentScholarshipController::class, 'show'])->name('scholarships.show');
    Route::get('/applications',                           [StudentApplicationController::class, 'index'])->name('applications.index');
    Route::get('/scholarships/{scholarship}/apply',       [StudentApplicationController::class, 'create'])->name('applications.create');
    Route::post('/scholarships/{scholarship}/apply',      [StudentApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}',             [StudentApplicationController::class, 'show'])->name('applications.show');
    Route::get('/profile',                                [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile',                               [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications',                          [StudentNotificationController::class, 'index'])->name('notifications.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                              [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('scholarships',                       AdminScholarshipController::class);
    Route::get('/applications',                           [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}',             [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/approve',    [AdminApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/reject',     [AdminApplicationController::class, 'reject'])->name('applications.reject');
    Route::get('/notifications',                          [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create',                   [AdminNotificationController::class, 'create'])->name('notifications.create');
    Route::post('/notifications',                         [AdminNotificationController::class, 'store'])->name('notifications.store');
});
