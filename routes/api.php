<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Api\ScholarshipApiController;
use App\Http\Controllers\Api\ApplicationApiController;
use App\Http\Controllers\Api\NotificationApiController;

Route::post('/register', [AuthenticationController::class, 'register']);
Route::post('/login', [AuthenticationController::class, 'login']);

// Admin only routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/get-users', [UserController::class, 'getUsers']);
    Route::post('/add-user', [UserController::class, 'addUser']);
    Route::put('/edit-user/{id}', [UserController::class, 'editUser']);
    Route::delete('/delete-user/{id}', [UserController::class, 'deleteUser']);
    Route::get('/get-students', [StudentController::class, 'getStudents']);
    Route::post('/add-student', [StudentController::class, 'addStudent']);
    Route::put('/edit-student/{id}', [StudentController::class, 'editStudent']);
    Route::delete('/delete-student/{id}', [StudentController::class, 'deleteStudent']);
    Route::post('/scholarships', [ScholarshipApiController::class, 'store']);
    Route::put('/scholarships/{id}', [ScholarshipApiController::class, 'update']);
    Route::delete('/scholarships/{id}', [ScholarshipApiController::class, 'destroy']);
    Route::post('/applications/{id}/approve', [ApplicationApiController::class, 'approve']);
    Route::post('/applications/{id}/reject', [ApplicationApiController::class, 'reject']);
    Route::post('/notifications', [NotificationApiController::class, 'store']);
    Route::get('/monitoring/scholars', [App\Http\Controllers\Api\MonitoringApiController::class, 'activeScholars']);
    Route::get('/monitoring/performance', [App\Http\Controllers\Api\MonitoringApiController::class, 'performance']);
});

// Authenticated routes (admin + student)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthenticationController::class, 'logout']);
    Route::get('/scholarships', [ScholarshipApiController::class, 'index']);
    Route::get('/scholarships/{id}', [ScholarshipApiController::class, 'show']);
    Route::get('/applications', [ApplicationApiController::class, 'index']);
    Route::get('/applications/{id}', [ApplicationApiController::class, 'show']);
    Route::get('/notifications', [NotificationApiController::class, 'index']);
    Route::get('/profile', [App\Http\Controllers\Api\ProfileApiController::class, 'show']);
    Route::put('/profile', [App\Http\Controllers\Api\ProfileApiController::class, 'update']);
});

// Student only routes
Route::middleware(['auth:sanctum', 'student'])->group(function () {
    Route::post('/applications/{scholarship_id}/apply', [ApplicationApiController::class, 'store']);
    Route::post('/applications/{application_id}/upload', [App\Http\Controllers\Api\UploadApiController::class, 'upload']);
});
