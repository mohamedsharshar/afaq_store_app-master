<?php

use Illuminate\Support\Facades\Route;
use Modules\Site\Http\Controllers\SiteController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('sites', SiteController::class)->names('site');
});

// Public category routes
Route::prefix('v1')->group(function () {
    Route::get('/categories', [SiteController::class, 'getCategories']);
    Route::get('/categories/all', [SiteController::class, 'getAllCategoriesWithSubs']);
    Route::get('/categories/{id}', [SiteController::class, 'getCategoryById']);
    Route::get('/categories/{parentId}/subcategories', [SiteController::class, 'getSubCategories']);
});
