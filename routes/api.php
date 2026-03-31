<?php

use App\Http\Controllers\ContentSupportProfessionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    CompanyProfileController,
    ContentManagementController,
    ContentCertificationController,
    ContentSupportingProfessionController,
    ContentServiceController,
    ContentInvestorController,
    CompanyGovernancesController,
    PostCategoriesController,
    PostsController,
    ContentK3Controller,
    PageController,
    DashboardController
};
use App\Http\Controllers\MediaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API
Route::prefix('releases')->group(function () {
    Route::get('media/{media:uuid}', [MediaController::class, 'show'])->whereUuid('media');
    Route::get('k3', [ContentK3Controller::class, 'indexUser']);
    Route::get('post-category', [PostCategoriesController::class, 'index']);
    Route::get('post', [PostsController::class, 'indexUser']);
    Route::get('post/{slug}', [PostsController::class, 'showBySlug']);
    Route::get('service', [ContentServiceController::class, 'indexUser']);
    Route::get('company-governance', [CompanyGovernancesController::class, 'indexUser']);
    Route::get('investor', [ContentInvestorController::class, 'indexUser']);
    Route::get('investor-category', [ContentInvestorController::class, 'category']);
    Route::get('menu', [PageController::class, 'indexUser']);
    Route::get('about/company-profile', [CompanyProfileController::class, 'indexUser']);
    Route::get('about/management', [ContentManagementController::class, 'indexUser']);
    Route::get('about/certification', [ContentCertificationController::class, 'indexUser']);
    Route::get('about/support-profession', [ContentSupportingProfessionController::class, 'indexUser']);
});


Route::middleware(['ensure.auth.gateway'])->prefix('web')->group(function () {
    Route::get('/protected-resource', function (Request $request) {
        return response()->json(['success' => true, 'message' => 'Access granted to protected resource']);
    });

    Route::prefix('about')->group(function () {
        Route::get('company-profile', [CompanyProfileController::class, 'companyProfile']);
        Route::get('vision-mission', [CompanyProfileController::class, 'visionMission']);        

        Route::prefix('company-profile')->group(function () {
            Route::get('/', [CompanyProfileController::class, 'index']);
            Route::post('/', [CompanyProfileController::class, 'store']);
            Route::get('{header}', [CompanyProfileController::class, 'show']);
            Route::put('{header}', [CompanyProfileController::class, 'update']);
            Route::delete('{header}', [CompanyProfileController::class, 'destroy']);
        });

        Route::prefix('certification')->group(function () {
            Route::get('/', [ContentCertificationController::class, 'index']);
            Route::post('/', [ContentCertificationController::class, 'store']);
            Route::get('{header}', [ContentCertificationController::class, 'show']);
            Route::put('{header}', [ContentCertificationController::class, 'update']);
            Route::delete('{header}', [ContentCertificationController::class, 'destroy']);
        });

        Route::prefix('management')->group(function () {
            Route::get('/', [ContentManagementController::class, 'index']);
            Route::post('/', [ContentManagementController::class, 'store']);
            Route::get('{header}', [ContentManagementController::class, 'show']);
            Route::put('{header}', [ContentManagementController::class, 'update']);
            Route::delete('{header}', [ContentManagementController::class, 'destroy']);
        });

        Route::prefix('support-profession')->group(function () {
            Route::get('/', [ContentSupportingProfessionController::class, 'index']);
            Route::post('/', [ContentSupportingProfessionController::class, 'store']);
            Route::get('{header}', [ContentSupportingProfessionController::class, 'show']);
            Route::put('{header}', [ContentSupportingProfessionController::class, 'update']);
            Route::delete('{header}', [ContentSupportingProfessionController::class, 'destroy']);
        });

        Route::apiResource('certification', ContentCertificationController::class);
        Route::apiResource('support-profession', ContentSupportingProfessionController::class);
    });

    Route::prefix('k3')->group(function () {
        Route::get('/', [ContentK3Controller::class, 'index']);
        Route::post('/', [ContentK3Controller::class, 'store']);
        Route::get('{header}', [ContentK3Controller::class, 'show']);
        Route::put('{header}', [ContentK3Controller::class, 'update']);
        Route::delete('{header}', [ContentK3Controller::class, 'destroy']);
    });

    Route::prefix('company-governance')->group(function () {
        Route::get('/', [CompanyGovernancesController::class, 'index']);
        Route::post('/', [CompanyGovernancesController::class, 'store']);
        Route::get('{header}', [CompanyGovernancesController::class, 'show']);
        Route::put('{header}', [CompanyGovernancesController::class, 'update']);
        Route::delete('{header}', [CompanyGovernancesController::class, 'destroy']);
    });

    Route::apiResource('post-category', PostCategoriesController::class);
    Route::prefix('post')->group(function () {
        Route::get('/', [PostsController::class, 'index']);
        Route::post('/', [PostsController::class, 'store']);
        Route::get('{header}', [PostsController::class, 'show']);
        Route::put('{header}', [PostsController::class, 'update']);
        Route::delete('{header}', [PostsController::class, 'destroy']);
    });

    Route::prefix('service')->group(function () {
        Route::get('/', [ContentServiceController::class, 'index']);
        Route::get('category', [ContentServiceController::class, 'category']);
        Route::post('/', [ContentServiceController::class, 'store']);
        Route::get('{header}', [ContentServiceController::class, 'show']);
        Route::put('{header}', [ContentServiceController::class, 'update']);
        Route::delete('{header}', [ContentServiceController::class, 'destroy']);
    });

    Route::prefix('investor')->group(function () {
        Route::get('category', [ContentInvestorController::class, 'allCategory']);
        Route::get('/', [ContentInvestorController::class, 'index']);
        Route::post('/', [ContentInvestorController::class, 'store']);
        Route::get('{header}', [ContentInvestorController::class, 'show']);
        Route::put('{header}', [ContentInvestorController::class, 'update']);
        Route::delete('{header}', [ContentInvestorController::class, 'delete']);
    });

    Route::prefix('menu')->group(function () {
        Route::get('tree', [PageController::class, 'tree']);
        Route::get('/', [PageController::class, 'index']);
        Route::post('/', [PageController::class, 'store']);
        Route::get('{header}', [PageController::class, 'show']);
        Route::put('{header}', [PageController::class, 'update']);
        Route::delete('{header}', [PageController::class, 'destroy']);
    });

    Route::prefix('dashboard')->group(function(){
        Route::get('/', [DashboardController::class, 'totalCount']);
    });


    // Route::get('menu/tree', [PageController::class, 'tree']);
    // Route::apiResource('menu', PageController::class);
});
