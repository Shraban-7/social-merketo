<?php

use App\Enums\UserType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if ($user = Auth::user()) {
        if ($user->user_type == UserType::ADMIN->value) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->user_type == UserType::PUBLISHER->value) {
            return redirect()->route('publisher.dashboard');
        }
        if ($user->user_type == UserType::ADVERTISER->value) {
            return redirect()->route('advertiser.dashboard');
        }
    }
    return redirect()->route('login');
})->name('login');

Route::prefix('notifications')->as('notifications.')->middleware('auth')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/count', [NotificationController::class, 'count'])->name('count');
    Route::post('/{notification}/update', [NotificationController::class, 'update'])->name('update');
});

Route::prefix('profile')->as('profile.')->middleware('auth')->group(function () {
    Route::get('/', [UserController::class, 'profile'])->name('index');
    Route::post('/', [UserController::class, 'updateProfile'])->name('update');
});

Route::match(['get', 'post'], '/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/tutorials/videos/{filename}', [TutorialController::class, 'video']);

Route::fallback(function () {
    return redirect('/');
});

Route::get('campaigns/{campaign}/download-content-report', [CampaignController::class, 'downloadReport'])
    ->name('campaigns.downloadReport');

Route::get('campaigns/{campaign}/download-report', [CampaignController::class, 'downloadCampaignReport'])
    ->name('campaigns.downloadCampaignReport');
