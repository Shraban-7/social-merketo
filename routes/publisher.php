<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Publisher\CampaignController;
use App\Http\Controllers\Publisher\ContentController;
use App\Http\Controllers\Publisher\DashboardController;
use App\Http\Controllers\Publisher\PageController;
use App\Http\Controllers\Publisher\TutorialController;

Route::middleware('auth')->group(function(){

    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('tutorials', [TutorialController::class, 'index'])->name('tutorials');

    Route::prefix('campaigns')->as('campaigns.')->group(function(){
        Route::get('/', [CampaignController::class, 'index'])->name('index');
        Route::get('/{campaign}/show', [CampaignController::class, 'show'])->name('show')->middleware('check.campaign.exists');
    });

    Route::prefix('contents')->as('contents.')->group(function(){
        Route::get('/', [ContentController::class, 'index'])->name('index');
        Route::post('/{campaign}/store', [ContentController::class, 'store'])->name('store');
        Route::post('/update', [ContentController::class, 'update'])->name('update');
        Route::post('/delete', [ContentController::class, 'delete'])->name('delete');
    });

    Route::prefix('pages')->as('pages.')->group(function(){
        Route::get('/', [PageController::class, 'index'])->name('index');
        Route::post('/{page}/update-token', [PageController::class, 'updateToken'])->name('updateToken');
    });
});
