<?php

use Illuminate\Support\Facades\Route;

// API routes are handled by routes/api.php
// All other routes serve the Vue SPA

use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\DesignationController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AuthController;

Route::prefix('api')->group(function () {
    Route::post('public/leads', [LeadController::class, 'storePublic']);
    Route::post('public/franchise-requests', [\App\Http\Controllers\Api\FranchiseController::class, 'requestFranchise']);
    Route::post('login', [AuthController::class, 'login']);
    
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);
        Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('leads/master', [LeadController::class, 'masterData']);
    Route::get('leads/export/excel', [LeadController::class, 'exportExcel']);
        Route::get('leads/export/pdf', [LeadController::class, 'exportPdf']);
        Route::get('system-settings', [\App\Http\Controllers\Api\SystemSettingController::class, 'getSettings']);
        Route::post('system-settings', [\App\Http\Controllers\Api\SystemSettingController::class, 'updateSettings']);
        
        Route::apiResource('users', UserController::class);
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('staffs', StaffController::class);
        Route::apiResource('designations', DesignationController::class);
        Route::post('franchise-onboarding/agreement', [\App\Http\Controllers\Api\FranchiseOnboardingController::class, 'submitAgreement']);
        Route::post('franchise-onboarding/training', [\App\Http\Controllers\Api\FranchiseOnboardingController::class, 'completeTraining']);
        Route::apiResource('regions', \App\Http\Controllers\Api\RegionController::class);
        Route::post('franchises/{franchise}/approve', [\App\Http\Controllers\Api\FranchiseController::class, 'approve']);
        Route::apiResource('franchises', \App\Http\Controllers\Api\FranchiseController::class);
        Route::apiResource('leads', LeadController::class);
    });
});

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');
