<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DomainController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\OrientationController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\FormationController;
use App\Http\Controllers\Api\AiController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);

    // Admin routes
    Route::get('/admin/stats', [AdminController::class, 'getStats']);
    Route::get('/admin/users', [AdminController::class, 'getUsers']);
    Route::get('/admin/users/{id}/details', [AdminController::class, 'getUserDetails']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);
    Route::get('/admin/activities', [AdminController::class, 'getRecentActivities']);

    // Orientation Test
    Route::get('/orientation/questions', [OrientationController::class, 'getQuestions']);
    Route::post('/orientation/submit', [OrientationController::class, 'submitTest']);
    Route::get('/orientation/results', [OrientationController::class, 'getResults']);
    Route::get('/orientation/results/latest', [OrientationController::class, 'getLatestResult']);

    // Admin Resources
    Route::apiResource('domains', DomainController::class);
    Route::apiResource('questions', QuestionController::class);
    Route::apiResource('formations', FormationController::class);
    Route::get('/formations/domain/{domainId}', [FormationController::class, 'getByDomain']);
    
    // AI Generation
    Route::post('/ai/generate-questions', [AiController::class, 'generateQuestions']);
    Route::post('/ai/save-questions', [AiController::class, 'saveQuestions']);

    // Admin Settings
    Route::get('/admin/settings', [\App\Http\Controllers\Api\AdminSettingController::class, 'index']);
    Route::post('/admin/settings', [\App\Http\Controllers\Api\AdminSettingController::class, 'update']);
});
