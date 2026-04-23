<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DomainController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\OrientationController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\FormationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);

    // Admin routes
    Route::get('/admin/stats', [AdminController::class, 'getStats']);

    // Orientation Test
    Route::get('/orientation/questions', [OrientationController::class, 'getQuestions']);
    Route::post('/orientation/submit', [OrientationController::class, 'submitTest']);
    Route::get('/orientation/results', [OrientationController::class, 'getResults']);
    Route::get('/orientation/results/latest', [OrientationController::class, 'getLatestResult']);

    // Admin Routes (Add a custom middleware if role check is needed)
    Route::apiResource('domains', DomainController::class);
    Route::apiResource('questions', QuestionController::class);
    
    // Courses and Lessons Management
    Route::apiResource('formations', \App\Http\Controllers\FormationController::class);
    Route::apiResource('courses', \App\Http\Controllers\CourseController::class);
    Route::apiResource('lessons', \App\Http\Controllers\LessonController::class);
    
    // For student/user view (if different from admin, maybe read-only routes? For now using apiResource)
    Route::get('/formations/{formation}/courses', [\App\Http\Controllers\CourseController::class, 'byFormation']);
    Route::get('/courses/{course}/lessons', [\App\Http\Controllers\LessonController::class, 'byCourse']);
});
