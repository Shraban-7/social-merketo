<?php

use App\Http\Controllers\Advertiser\DashboardController;
use App\Http\Controllers\Advertiser\CampaignController;
use App\Http\Controllers\Advertiser\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('advertisers')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('profile')->as('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'profile'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('changePassword');
        Route::post('/password-update', [ProfileController::class, 'updatePassword'])->name('update.password');
        Route::post('/update/image', [ProfileController::class, 'updateImage'])->name('update.image');
    });

    Route::prefix('campaigns')->as('campaigns.')->group(function () {
        Route::get('/', [CampaignController::class, 'index'])->name('index');
        Route::get('/create', [CampaignController::class, 'create'])->name('create');
        Route::post('/store', [CampaignController::class, 'store'])->name('store');
        Route::get('/{campaign}/show', [CampaignController::class, 'show'])->name('show');
        Route::post('/{campaign}/delete', [CampaignController::class, 'delete'])->name('delete');
        Route::get('/{campaign}/report', [CampaignController::class, 'report'])->name('report');
        Route::get('/{campaign}/download-report', [CampaignController::class, 'downloadReport'])->name('downloadReport');
        Route::get('/{campaign}/contents', [CampaignController::class, 'contents'])->name('contents');
        Route::get('/{campaign}/download-contents/', [CampaignController::class, 'downloadReport'])->name('downloadContentReport');
        Route::get('/get-category-publisher', [CampaignController::class, 'loadCategoryPublisher'])->name('loadCategoryPublisher');
    });
});
