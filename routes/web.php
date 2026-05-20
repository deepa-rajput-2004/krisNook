<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\SizeController;

// ----------------------
// Frontend Routes
// ----------------------
Route::get('/collection', [CollectionController::class, 'frontendIndex'])->name('site.collection');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collection', [CollectionController::class, 'frontendIndex'])->name('site.collection');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');



use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Middleware\IsAdmin;

// ----------------------
// Admin Routes
// ----------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Product CRUD
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Category CRUD
        Route::resource('categories', CategoryController::class);

        // Collection CRUD
        Route::resource('collections', CollectionController::class);

        // Order management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users');

        // Coupon CRUD
        Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
        Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
        Route::put('/coupons/{id}', [AdminCouponController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{id}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');
        Route::post('/coupons/{id}/toggle', [AdminCouponController::class, 'toggleStatus'])->name('coupons.toggle');

        // Size CRUD
        Route::resource('sizes', SizeController::class);
    });
});



Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class,'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class,'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::get('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');


Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

Route::get('/login',[AuthController::class,'login'])->name('login');
Route::post('/login',[AuthController::class,'loginPost'])->name('login.post');



Route::get('/register', [RegisterController::class,'show'])->name('register.show');
Route::post('/register', [RegisterController::class,'register'])->name('register.perform');


use App\Http\Controllers\AddressController;
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->prefix('account')->group(function () {
    Route::get('/', function () {
        $addresses = Auth::user()->addresses()->latest()->get();
        return view('site.user.account', compact('addresses'));
    })->name('account');

    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/address', [AddressController::class, 'store'])->name('address.store');
    Route::get('/addresses', [AddressController::class, 'index'])->name('address.index');
    Route::delete('/address/{id}', [AddressController::class, 'destroy'])->name('address.destroy');
    Route::post('/address/{id}/default', [AddressController::class, 'setDefault'])->name('address.default');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product_id}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');


Route::get('/live-search',[HomeController::class,'liveSearch'])->name('live.search');

// Static Pages
Route::view('/shipping-delivery', 'site.pages.shipping')->name('shipping');
Route::view('/refund-returns', 'site.pages.returns')->name('returns');
Route::view('/privacy-policy', 'site.pages.privacy')->name('privacy');
Route::view('/terms-conditions', 'site.pages.terms')->name('terms');
Route::view('/support', 'site.pages.support')->name('support');


Route::post('/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store')
    ->middleware('auth');

   Route::get('/product/{id}', [ProductController::class, 'show'])
    ->name('site.single');