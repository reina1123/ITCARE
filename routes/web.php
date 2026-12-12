<?php

use App\Http\Controllers\{AuthController, DashboardController, PageController, ShopController};
use App\Http\Controllers\{CartController, CheckoutController, OrderController};
use App\Http\Controllers\Admin\{CategoryController, ProductController};
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop');
Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.index');
    Route::post('/cart', 'add')->name('cart.add');
    Route::patch('/cart/store', 'changeStore')->name('cart.store');
    Route::patch('/cart/{product}', 'update')->name('cart.update');
    Route::delete('/cart/{product}', 'remove')->name('cart.remove');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin,staff,technician,customer'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/app/{slug}', [PageController::class, 'show'])->name('page');
    Route::get('/search', [PageController::class, 'search'])->name('search');
    Route::get('/notifications', [PageController::class, 'notifications'])->name('notifications');
    Route::patch('/notifications/{notification}', [PageController::class, 'read'])->name('notifications.read');
});

foreach (['admin', 'staff', 'technician', 'customer'] as $role) {
    Route::middleware(['auth', "role:$role"])->prefix($role)->name("$role.")->group(function () use ($role) {
        Route::get('/dashboard', [DashboardController::class, $role])->name('dashboard');
    });
}

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/customer/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/customer/orders/{order}', [OrderController::class, 'show'])->name('customer.orders.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::patch('/products/{product}/images/{image}', [ProductController::class, 'primary'])->name('products.images.primary');
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/categories/{category}/edit', [CategoryController::class, 'index'])->name('categories.edit');
});
