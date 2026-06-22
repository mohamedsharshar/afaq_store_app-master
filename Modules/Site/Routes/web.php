<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

use Modules\Site\Http\Controllers\Admin\Auth\LoginController;
use Modules\Site\Http\Controllers\Admin\Auth\RegisterController;
use Modules\Site\Http\Controllers\BlogController;
use Modules\Site\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\Site\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\Site\Http\Controllers\Auth\PasswordController;
use Modules\Site\Http\Controllers\Auth\RegisteredUserController;
use Modules\Site\Http\Controllers\ProductController;
use Modules\Site\Http\Controllers\ProfileController;
use Modules\Site\Http\Controllers\SaleController;
use Modules\Site\Http\Controllers\SiteController;
use Modules\Site\Http\Controllers\StaticPagesController;
use Modules\Site\Livewire\Site\Classes\Details;
use Modules\Site\Livewire\Site\Classes\Index as ClassesIndex;
use Modules\Site\Livewire\Site\Payments\Index as PaymentIndex;
use Modules\Site\Livewire\Site\FindTeacher\FindTeacher;
use Modules\Site\Livewire\Site\SubscriptionPlans\SitePlans;
use Modules\Site\Livewire\Site\Home\Home;
use Modules\Site\Livewire\Site\Teacher\TeacherDetail;



Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('sites', SiteController::class)->names('site');
});



Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/about-us', [StaticPagesController::class, 'aboutUs'])->name('about-us');
Route::get('/contact-us', [StaticPagesController::class, 'contactUs'])->name('contact_us');
Route::post('/contact/store', [StaticPagesController::class, 'contactStore'])->name('contact.store');
Route::get('/return-policy', [StaticPagesController::class, 'returnPolicy'])->name('return_policy');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blogs.show');
Route::post('/blogs/{id}/comment', [BlogController::class, 'storeComment'])->name('blogs.comment.store');
Route::get('/product-details/{id}', [ProductController::class, 'productDetails'])->name('productDetails');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/carts', [ProductController::class, 'carts'])->name('carts');
// Category routes
Route::get('/categories', [SiteController::class, 'getCategories'])->name('categories');
Route::get('/categories/all', [SiteController::class, 'getAllCategoriesWithSubs'])->name('categories.all');
Route::get('/categories/{id}', [SiteController::class, 'getCategoryById'])->name('categories.show');
Route::get('/categories/{parentId}/subcategories', [SiteController::class, 'getSubCategories'])->name('categories.subcategories');

Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
Route::get('/sales/{id}/products', [SaleController::class, 'products'])->name('sales.products');


Route::get('lang/{lang}', function ($lang) {
    $availableLocales = ['en', 'ar'];

    if (!in_array($lang, $availableLocales)) {
        abort(404);
    }

    session()->put('locale', $lang);
    Cookie::queue('locale', $lang, 43200);

    return redirect()->back();
})->name('lang_switch');



Route::middleware('guest:site')->group(function () {
    // dd(App::getLocale());
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])->name('save_register');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('save_login');

});

Route::middleware('auth:site')->group(function () {
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/user/profile', [ProfileController::class, 'account'])->name('profile');
    Route::get('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/user/dashbaord', [ProfileController::class, 'dashbaord'])->name('user_dashboard');
    Route::get('/user/wishlist', [ProfileController::class, 'wishlist'])->name('user_wishlist');
    Route::get('/user/orders', [ProfileController::class, 'orders'])->name('user_orders');
    Route::post('/order/cancel/{id}', [ProfileController::class, 'cancelOrder'])->name('order_cancel');
    Route::get('/user/orders/invoice/{id}', [ProfileController::class, 'invoice'])->name('order_invoice');
    // Route::get('/user/change_password', [ProfileController::class, 'change_password'])->name('user_change_password');
    Route::get('/user/addresses', [ProfileController::class, 'addresses'])->name('user_addresses');
    Route::get('/user/add_address', [ProfileController::class, 'add_address'])->name('user_add_address');
    Route::post('/user/save_address', [ProfileController::class, 'save_address'])->name('user_save_address');
    Route::get('/user/profile/edit', [ProfileController::class, 'edit_profile'])->name('user_edit_profile');
    Route::put('/user/profile/update', [ProfileController::class, 'update_profile'])->name('user_update_profile');

    Route::post('/profile/update-photo', [ProfileController::class, 'update_profile_photo'])->name('profile.update-photo');
});
