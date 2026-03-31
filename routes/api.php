<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\SettingController;

// Public API
Route::prefix('releases')->group(function () {
    Route::get('banner', [BannerController::class, 'indexPublic']);
    Route::get('page', [PageController::class, 'index']);
    Route::get('page/{slug}', [PageController::class, 'showBySlug']);
    Route::get('setting', [SettingController::class, 'indexPublic']);
    Route::post('contact', [ContactMessageController::class, 'store']);
});

// Protected API (gateway auth)
Route::middleware(['ensure.auth.gateway'])->prefix('web')->group(function () {

    // Pages
    Route::prefix('page')->group(function () {
        Route::get('/', [PageController::class, 'index']);
        Route::post('/', [PageController::class, 'store']);
        Route::get('{page}', [PageController::class, 'show']);
        Route::put('{page}', [PageController::class, 'update']);
        Route::delete('{page}', [PageController::class, 'destroy']);
    });

    // Banners
    Route::prefix('banner')->group(function () {
        Route::get('/', [BannerController::class, 'index']);
        Route::post('/', [BannerController::class, 'store']);
        Route::get('{banner}', [BannerController::class, 'show']);
        Route::put('{banner}', [BannerController::class, 'update']);
        Route::patch('{banner}/toggle-active', [BannerController::class, 'toggleActive']);
        Route::delete('{banner}', [BannerController::class, 'destroy']);
    });

    // Contact Messages
    Route::prefix('contact')->group(function () {
        Route::get('/', [ContactMessageController::class, 'index']);
        Route::get('{contactMessage}', [ContactMessageController::class, 'show']);
        Route::patch('{contactMessage}/read', [ContactMessageController::class, 'markAsRead']);
        Route::delete('{contactMessage}', [ContactMessageController::class, 'destroy']);
    });

    // Settings
    Route::prefix('setting')->group(function () {
        Route::get('/', [SettingController::class, 'index']);
        Route::post('/', [SettingController::class, 'store']);
        Route::patch('/bulk', [SettingController::class, 'bulkUpdate']);
        Route::get('{key}', [SettingController::class, 'show']);
        Route::put('{key}', [SettingController::class, 'update']);
        Route::delete('{key}', [SettingController::class, 'destroy']);
    });
});