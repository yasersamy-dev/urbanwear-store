<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StripeController;
//admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;


Route::get('/',[HomeController::class,'index'])->name('home.index');
Route::get('/search',[HomeController::class,'search'])->name('search');
Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/category/{category:slug}/{product:slug}',[ProductController::class,'show'])->name('product.show');


//cart
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update']);
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


//wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
//Auth
Route::get('/login', [LoginController::class, 'ShowLogin'])->name('ShowLogin');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/register', [RegisterController::class, 'ShowRegister'])->name('ShowRegister');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
//checkout
Route::middleware('auth')->group(function(){
    // User order
    Route::get('/my-orders',[UserOrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{id}',[UserOrderController::class, 'show'])->name('orders.show');

    //  pages checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::post('/checkout/buy-now/{product}', [CheckoutController::class, 'buyNow'])->name('checkout.buyNow');
    
    // notifications
    Route::post('/notifications/mark-as-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['status' => 'done']);
     })->name('notifications.read');
     
    Route::get('/checkout/success',[StripeController::class,'success'])->name('checkout.success');

    Route::get('/checkout/cancel', function () {
    return view('checkout.cancel');})->name('checkout.cancel');
});

   Route::post('/stripe/webhook', [StripeController::class, 'handle']);

   Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('users', UserController::class);
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/status',[OrderController::class,'updateStatus'])
    ->name('orders.updateStatus');
    
});



