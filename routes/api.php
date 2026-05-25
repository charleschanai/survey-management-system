<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SurveyController;
use App\Http\Controllers\Api\ResponseController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Public 2FA verification (no auth)
Route::post('/login/2fa', [AuthController::class, 'verifyTwoFactor']);

// Public survey routes (no auth)
Route::get('/public/surveys/{uuid}', [SurveyController::class, 'publicShow']);
Route::post('/public/surveys/{uuid}/submit', [SurveyController::class, 'publicSubmit']);

// Public categories
Route::get('/categories', [CategoryController::class, 'index']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/profile/2fa/enable', [AuthController::class, 'enableTwoFactor']);
    Route::post('/profile/2fa/disable', [AuthController::class, 'disableTwoFactor']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/surveys/available', [SurveyController::class, 'available']);
    Route::get('/surveys/{survey}', [SurveyController::class, 'show']);
    Route::post('/surveys/{survey}/submit', [SurveyController::class, 'submit']);

    Route::get('/responses', [ResponseController::class, 'index']);
    Route::get('/responses/{response}', [ResponseController::class, 'show']);

    Route::middleware('surveyer')->group(function () {
        Route::get('/surveyer/surveys', [SurveyController::class, 'index']);
        Route::post('/surveyer/surveys', [SurveyController::class, 'store']);
        Route::put('/surveyer/surveys/{survey}', [SurveyController::class, 'update']);
        Route::delete('/surveyer/surveys/{survey}', [SurveyController::class, 'destroy']);
        Route::post('/surveyer/surveys/{survey}/publish', [SurveyController::class, 'publish']);
        Route::post('/surveyer/surveys/{survey}/close', [SurveyController::class, 'close']);
        Route::post('/surveyer/surveys/{survey}/reopen', [SurveyController::class, 'reopen']);
        Route::post('/surveyer/surveys/{survey}/duplicate', [SurveyController::class, 'duplicate']);
        Route::put('/surveyer/surveys/{survey}/questions', [SurveyController::class, 'updateQuestions']);
        Route::post('/surveyer/surveys/{survey}/toggle-anonymous', [SurveyController::class, 'toggleAnonymous']);
        Route::get('/surveyer/surveys/{survey}/export-csv', [SurveyController::class, 'exportCsv']);
        Route::get('/surveyer/surveys/{survey}/export-excel', [SurveyController::class, 'exportExcel']);
        Route::get('/surveyer/surveys/{survey}/export-pdf', [SurveyController::class, 'exportPdf']);
        Route::post('/surveyer/surveys/bulk-delete', [SurveyController::class, 'bulkDelete']);

        Route::get('/surveyer/responses', [ResponseController::class, 'surveyerIndex']);
        Route::get('/surveyer/responses/{response}', [ResponseController::class, 'surveyerShow']);
        Route::post('/surveyer/responses/{response}/feedback', [ResponseController::class, 'addFeedback']);
        Route::post('/surveyer/responses/bulk-review', [ResponseController::class, 'bulkReview']);
        Route::get('/surveyer/responses/export-csv', [ResponseController::class, 'exportCsv']);

        Route::get('/surveyer/reports', [ReportController::class, 'index']);
        Route::get('/surveyer/reports/{survey}', [ReportController::class, 'show']);

        Route::get('/activity-logs', [SurveyController::class, 'activityLog']);
    });

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/stats', [AdminController::class, 'stats']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::put('/users/{user}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
        Route::get('/surveys', [AdminController::class, 'allSurveys']);
        Route::delete('/surveys/{survey}', [AdminController::class, 'deleteSurvey']);
    });
});
