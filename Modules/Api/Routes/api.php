<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureApiAuthenticated;
use Modules\Api\Http\Controllers\ApiCategoryController;
use Modules\Api\Http\Controllers\ApiController;
use Modules\Api\Http\Controllers\AuthController;
use Modules\Api\Http\Controllers\NotificationsController;
use Modules\Api\Http\Controllers\PreparerOrderController;
use Modules\Api\Http\Controllers\ProductController;
use Modules\Api\Http\Controllers\OrderController;
use Modules\Api\Http\Controllers\SaleController;
use Modules\Api\Http\Controllers\UserAddressController;
use Modules\Api\Http\Controllers\StaticPageController;
use Modules\Api\Http\Controllers\CouponController;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::middleware('auth:api')->group(function () {
            Route::get('profile', [AuthController::class, 'profile']);
            Route::post('logout', [AuthController::class, 'logout']);

        });
    });
    Route::get('get_categories/{id?}', [ApiCategoryController::class, 'index'])->name('get_categories');
    Route::get('categories/show/{id}', [ApiCategoryController::class,'show']);
    Route::get('get_category_products/{product_id}', [ApiCategoryController::class,'getCategoryProducts']);

    // products
    Route::get('get_products', [ProductController::class, 'getProducts']);
    Route::get('search_products', [ProductController::class, 'searchProducts']);
    Route::get('filter_products', [ProductController::class, 'filterProducts']);
    Route::get('search_and_filter', [ProductController::class, 'searchAndFilterProducts']);
    Route::get('debug_search', [ProductController::class, 'debugSearch']);
    Route::get('show_product/{id}', [ProductController::class, 'showProduct']);
    Route::get('get_offers', [ProductController::class, 'getSales']);
    Route::get('show_offer/{id}', [ProductController::class, 'showSale']);
    // weekly discount
    Route::get('weekly_discount', [ProductController::class, 'getWeeklyDiscount']);
    Route::get('weekly_discount/products', [ProductController::class, 'getWeeklyDiscountProducts']);

    Route::get('about_us', [StaticPageController::class, 'getAboutUs']);
    Route::post('contact_us', [StaticPageController::class, 'contactStore']);
    Route::get('return_policy', [StaticPageController::class, 'returnPolicy']);

    // sliders (advertising type 1)
    Route::get('sliders', [ProductController::class, 'getSliders']);

    // coupons
    Route::post('validate_coupon', [CouponController::class, 'validateCoupon']);
    Route::get('active_coupons', [CouponController::class, 'getActiveCoupons']);
    Route::middleware([EnsureApiAuthenticated::class])->group(function () {
        Route::apiResource('apis', ApiController::class)->names('api');


        // orders
        Route::post('save_order', [ProductController::class, 'save_order']);
        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{id}', [OrderController::class, 'show']);

        // sales
        Route::post('update_profile', [AuthController::class, 'updateProfile']);
        Route::post('update_location', [AuthController::class, 'updateLocation']);
        Route::post('update_password', [AuthController::class, 'updatePassword']);

        // favorites
        Route::post('add_favorite', [ProductController::class, 'addFavorite']);
        Route::post('remove_favorite', [ProductController::class, 'removeFavorite']);
        Route::post('toggle_favorite', [ProductController::class, 'toggleFavorite']);
        Route::get('get_favorites', [ProductController::class, 'getFavorites']);

        // user addresses
        Route::get('addresses', [UserAddressController::class, 'index']);
        Route::post('addresses', [UserAddressController::class, 'store']);
        Route::delete('addresses/{id}', [UserAddressController::class, 'destroy']);
        Route::post('addresses/{id}/default', [UserAddressController::class, 'setDefault']);

        // static pages
        Route::get('terms_conditions', [StaticPageController::class, 'getTermsAndConditions']);
        Route::get('static_page/{id}', [StaticPageController::class, 'getStaticPage']);
        Route::get('static_pages', [StaticPageController::class, 'getAllStaticPages']);


        //reparer
        Route::get('available-orders', [PreparerOrderController::class, 'availableOrders']);
        Route::post('orders/{orderId}/start-preparation', [PreparerOrderController::class, 'startPreparation']);
        Route::post('orders/{orderId}/complete-preparation', [PreparerOrderController::class, 'completePreparation']);
        Route::post('orders/{orderId}/propose-alternatives', [PreparerOrderController::class, 'proposeAlternatives']);

        // Route::post('orders/{orderDetailId}/accept-alternative', [PreparerOrderController::class, 'acceptAlternative']);
        // Route::post('orders/{orderDetailId}/reject-alternative', [PreparerOrderController::class, 'rejectAlternative']);
        // Route::post('orders/{orderId}/reject-all-alternatives', [PreparerOrderController::class, 'rejectAllAlternatives']);
        // Route::post('orders/{orderId}/reject', [PreparerOrderController::class, 'rejectOrder']);
        Route::post('/orders/{type}/{id}', [PreparerOrderController::class, 'handleOrderAction']);

        Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.t');
        Route::get('/notifications/unread-count', [NotificationsController::class, 'get_unread_count']);


    });
});

//get categories
