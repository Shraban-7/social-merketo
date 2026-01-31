<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Admin\AdvertiserController;
use App\Http\Controllers\Admin\FacebookAccountController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PublisherChannelController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TutorialController;

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::prefix('content-categories')->as('contentCategories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::post('/{category}/update', [CategoryController::class, 'update'])->name('update');
    });

    Route::prefix('advertisers')->as('advertisers.')->group(function () {
        Route::get('/', [AdvertiserController::class, 'index'])
            ->name('index')
            ->middleware('permission:advertisers.index');
        Route::get('/create', [AdvertiserController::class, 'create'])
            ->name('create')
            ->middleware('permission:advertisers.create');
        Route::post('/store', [AdvertiserController::class, 'store'])
            ->name('store')
            ->middleware('permission:advertisers.create');
        Route::get('/{username}/edit', [AdvertiserController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:advertisers.edit');
        Route::post('/{username}/update', [AdvertiserController::class, 'update'])
            ->name('update')
            ->middleware('permission:advertisers.edit');
        Route::post('/{username}/delete', [AdvertiserController::class, 'delete'])
            ->name('delete')
            ->middleware('permission:advertisers.edit');
    });

    Route::prefix('publishers')->as('publishers.')->group(function () {
        Route::get('/', [PublisherController::class, 'index'])
            ->name('index')
            ->middleware('permission:publishers.index');
        Route::get('/create', [PublisherController::class, 'create'])
            ->name('create')
            ->middleware('permission:publishers.create');
        Route::post('/store', [PublisherController::class, 'store'])
            ->name('store')
            ->middleware('permission:publishers.create');
        Route::get('/{username}/edit', [PublisherController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:publishers.edit');
        Route::post('/{username}/update', [PublisherController::class, 'update'])
            ->name('update')
            ->middleware('permission:publishers.edit');
        Route::post('/{user}/delete', [PublisherController::class, 'delete'])
            ->name('delete');
    });

    Route::prefix('packages')->as('packages.')->group(function () {
        Route::get('/', [PackageController::class, 'index'])
            ->name('index')
            ->middleware('permission:packages.index');
        Route::get('/create', [PackageController::class, 'create'])
            ->name('create')
            ->middleware('permission:packages.create');
        Route::post('/store', [PackageController::class, 'store'])
            ->name('store')
            ->middleware('permission:packages.create');
        Route::get('/{package}/edit', [PackageController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:packages.edit');
        Route::post('/{package}/update', [PackageController::class, 'update'])
            ->name('update')
            ->middleware('permission:packages.edit');
    });

    Route::prefix('fb-accounts')->as('facebookManagerAccounts.')->group(function () {
        Route::get('/', [FacebookAccountController::class, 'index'])->name('index')
            ->middleware('permission:fb-accounts.index');
        Route::post('/store', [FacebookAccountController::class, 'store'])->name('store');
        Route::post('/{account}/update', [FacebookAccountController::class, 'update'])->name('update');
    });

    Route::prefix('channels')->as('channels.')->group(function () {
        Route::get('/', [PublisherChannelController::class, 'index'])
            ->name('index')
            ->middleware('permission:channels.index');
        Route::post('/store', [PublisherChannelController::class, 'store'])
            ->name('store')
            ->middleware('permission:channels.index');
    });
    Route::prefix('pages')->as('pages.')->group(function () {
        Route::get('/', [PublisherChannelController::class, 'pages'])
            ->name('index')->middleware('permission:pages.index');

        Route::post('{page}/update', [PublisherChannelController::class, 'update'])->name('update');
        Route::post('{page}/update-token', [PublisherChannelController::class, 'updateToken'])->name('updateToken');
    });

    Route::prefix('campaigns')->as('campaigns.')->group(function () {
        Route::get('/', [CampaignController::class, 'index'])
            ->name('index')
            ->middleware('permission:campaigns.index');
        Route::get('/{campaign}/show', [CampaignController::class, 'show'])
            ->name('show')
            ->middleware('permission:campaigns.show');

        Route::post('/{campaign}/update', [CampaignController::class, 'update'])->name('update');
        Route::post('/{campaign}/complete', [CampaignController::class, 'complete'])->name('complete');
        Route::post('/{campaign}/delete', [CampaignController::class, 'delete'])->name('delete');

        Route::get('/{campaign}/report', [CampaignController::class, 'report'])
            ->name('report')
            ->middleware('permission:campaigns.show');

        Route::get('/{campaign}/facebook-api', [CampaignController::class, 'facebookApi'])
            ->name('facebookApi');
        Route::post('/{campaign}/facebook-api', [CampaignController::class, 'submitFacebookApi'])
            ->name('submitFacebookApi');

        Route::get('/{campaign}/download-report', [CampaignController::class, 'downloadReport'])
            ->name('downloadReport');

        Route::post('/{campaign}/addPublisher', [CampaignController::class, 'addPublisher'])
            ->name('addPublisher')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/approval', [CampaignController::class, 'campaignApproval'])
            ->name('approve')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/rejection', [CampaignController::class, 'campaignReject'])
            ->name('reject')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/insights', [CampaignController::class, 'updateInsights'])
            ->name('updateInsights')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/rate-edit', [CampaignController::class, 'rateEdit'])
            ->name('rateEdit')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/audience', [CampaignController::class, 'audience'])
            ->name('audience')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/ageGroup', [CampaignController::class, 'ageGroup'])
            ->name('ageGroup')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/campaign-region', [CampaignController::class, 'campaignRegion'])
            ->name('campaignRegion')
            ->middleware('permission:campaigns.show');
        Route::post('/{campaign}/save-contents', [CampaignController::class, 'addContents'])
            ->name('addContents')
            ->middleware('permission:campaigns.show');
        Route::post('/update-contents', [CampaignController::class, 'updateContents'])
            ->name('updateContents')
            ->middleware('permission:campaigns.show');
        Route::post('/delete-contents', [CampaignController::class, 'deleteContents'])
            ->name('deleteContents')
            ->middleware('permission:campaigns.show');
        Route::get('/{campaign}/contents/', [CampaignController::class, 'contents'])
            ->name('contents')
            ->middleware('permission:campaigns.contents');
        Route::get('/{campaign}/download-contents/', [CampaignController::class, 'downloadContentTable'])
            ->name('downloadContentTable')
            ->middleware('permission:campaigns.contents');
        Route::post('/contents/approve', [CampaignController::class, 'approveContents'])
            ->name('approveContents')
            ->middleware('permission:campaigns.contents');
    });

    Route::prefix('users')->as('users.')->group(function () {
        Route::get('/{user:username}', [UserController::class, 'show'])
            ->name('show')
            ->middleware('permission:users.show');
        Route::get('/', [UserController::class, 'index'])
            ->name('index')
            ->middleware('permission:users.index');
        Route::post('/store', [UserController::class, 'store'])->name('store')
            ->middleware('permission:users.index');
        Route::get('/edit/{user}', [UserController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:users.index');
        Route::post('/update', [UserController::class, 'update'])
            ->name('update')
            ->middleware('permission:users.index');
        Route::delete('/{user}/delete', [UserController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:users.index');
    });

    Route::prefix('roles')->as('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])
            ->name('index')
            ->middleware('permission:roles.index');
        Route::get('/create', [RoleController::class, 'create'])
            ->name('create')
            ->middleware('permission:roles.create');
        Route::post('/store', [RoleController::class, 'store'])
            ->name('store')
            ->middleware('permission:roles.create');
        Route::get('{role}/edit', [RoleController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:roles.edit');
        Route::put('/{role}/update', [RoleController::class, 'update'])
            ->name('update')
            ->middleware('permission:roles.edit');
        Route::delete('/{role}/delete', [RoleController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:roles.delete');
    });

    Route::match(['get', 'post'], '/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::get('/tutorials', [TutorialController::class, 'index'])->name('tutorials.index');
});
