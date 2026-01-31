<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\ContentCategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('settings', [SettingController::class, 'index']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('notifications', [NotificationController::class, 'index']);

    Route::get('categories', [ContentCategoryController::class, 'index']);
    Route::get('dashboard', [DashboardController::class, 'dashboard']);

    Route::prefix('profile')->group(function () {
        Route::get('/', [UserController::class, 'profile']);
        Route::post('/', [UserController::class, 'update']);
        Route::post('/password', [UserController::class, 'updatePassword']);
        Route::post('/image', [UserController::class, 'updateImage']);
    });

    Route::prefix('campaigns')->group(function () {
        Route::get('/', [CampaignController::class, 'index']);
        Route::get('/{campaign}/show', [CampaignController::class, 'show']);
        Route::get('/{campaign}/contents', [CampaignController::class, 'contents']);
        Route::post('/{campaign}/delete', [CampaignController::class, 'delete']);
        Route::get('/data', [CampaignController::class, 'data']);
        Route::post('/store', [CampaignController::class, 'store']);
    });

    Route::get('/packages', [PackageController::class, 'index']);
});
