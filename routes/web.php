<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\ProductController as SanPhamController;
use App\Http\Controllers\frontend\ContactController as LienHeController;
use App\Http\Controllers\frontend\RegisterController as DangkyController;
use App\Http\Controllers\frontend\LoginController as DangnhapController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\ProductController;
use App\Http\Controllers\backend\BannerController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\BrandController;
use App\Http\Controllers\backend\TopicController;
use App\Http\Controllers\backend\PostController;
use App\Http\Controllers\backend\ContactController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\backend\OrderController;
use App\Http\Controllers\backend\MenuController;
use App\Http\Controllers\backend\AuthController;

// ===== FRONTEND ROUTES ===== //
Route::get('/', [HomeController::class, 'index'])->name('site.home');
Route::get('/product', [SanPhamController::class, 'index'])->name('site.product');
Route::get('/product/{slug}', [SanPhamController::class, 'detail'])->name('site.product_detail');
Route::get('/contact', [LienHeController::class, 'index'])->name('site.contact');
Route::get('/products/search', [SanPhamController::class, 'search'])->name('products.search');

Route::get('/dang-ky', [DangkyController::class, 'showForm'])->name('site.register');
Route::post('/dang-ky', [DangkyController::class, 'register'])->name('site.register.store');

Route::get('/dang-nhap', [DangnhapController::class, 'showForm'])->name('site.login');
Route::post('/dang-nhap', [DangnhapController::class, 'login'])->name('site.login.submit');
Route::post('/dang-xuat', [DangnhapController::class, 'logout'])->name('site.logout');


// ===== BACKEND ROUTES ===== //
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('login', [AuthController::class, 'dologin'])->name('admin.dologin');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('loginadmin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Product Routes
        Route::prefix('product')->name('product.')->group(function () {
            Route::get('/trash', [ProductController::class, 'trash'])->name('trash');
            Route::post('/restore/{id}', [ProductController::class, 'restore'])->name('restore');
            Route::delete('/delete/{id}', [ProductController::class, 'delete'])->name('delete');
            Route::get('/status/{id}', [ProductController::class, 'status'])->name('status');
        });
        Route::resource('product', ProductController::class);

        // Brand Routes
        Route::prefix('brand')->name('brand.')->group(function () {
            Route::get('/trash', [BrandController::class, 'trash'])->name('trash');
            Route::post('/restore/{brand}', [BrandController::class, 'restore'])->name('restore');
            Route::delete('/delete/{brand}', [BrandController::class, 'delete'])->name('delete');
            Route::get('/status/{brand}', [BrandController::class, 'status'])->name('status');
        });
        Route::resource('brand', BrandController::class);

        // Banner Routes
        Route::prefix('banner')->group(function () {
            Route::get('/trash', [BannerController::class, 'trash'])->name('banner.trash');
           Route::post('/restore/{banner}', [BannerController::class, 'restore'])->name('banner.restore');
Route::delete('/delete/{banner}', [BannerController::class, 'forceDelete'])->name('banner.forceDelete');
 Route::get('/status/{banner}', [BannerController::class, 'status'])->name('banner.status');
        });
        Route::resource('banner', BannerController::class);

        // Category Routes
        Route::prefix('category')->group(function () {
            Route::get('/trash', [CategoryController::class, 'trash'])->name('category.trash');
            Route::post('/restore/{category}', [CategoryController::class, 'restore'])->name('category.restore');
            Route::delete('/delete/{category}', [CategoryController::class, 'delete'])->name('category.delete');
            Route::get('/status/{category}', [CategoryController::class, 'status'])->name('category.status');
        });
        Route::resource('category', CategoryController::class);

        // Topic Routes
        Route::prefix('topic')->group(function () {
            Route::get('/trash', [TopicController::class, 'trash'])->name('topic.trash');
            Route::post('/restore/{topic}', [TopicController::class, 'restore'])->name('topic.restore');
            Route::delete('/delete/{topic}', [TopicController::class, 'delete'])->name('topic.delete');
            Route::get('/status/{topic}', [TopicController::class, 'status'])->name('topic.status');
        });
        Route::resource('topic', TopicController::class);

        // Post Routes
        Route::prefix('post')->group(function () {
            Route::get('/trash', [PostController::class, 'trash'])->name('post.trash');
            Route::post('/restore/{post}', [PostController::class, 'restore'])->name('post.restore');
            Route::delete('/delete/{post}', [PostController::class, 'delete'])->name('post.delete');
            Route::get('/status/{post}', [PostController::class, 'status'])->name('post.status');
        });
        Route::resource('post', PostController::class);

        // Contact Routes
        Route::prefix('contact')->group(function () {
            Route::get('/trash', [ContactController::class, 'trash'])->name('contact.trash');
            Route::post('/restore/{id}', [ContactController::class, 'restore'])->name('contact.restore');
            Route::delete('/delete/{id}', [ContactController::class, 'delete'])->name('contact.delete');
            Route::get('/status/{id}', [ContactController::class, 'status'])->name('contact.status');
        });
        Route::resource('contact', ContactController::class);

        // User Routes
        Route::prefix('user')->group(function () {
            Route::get('/trash', [UserController::class, 'trash'])->name('trash');
            Route::post('/restore/{id}', [UserController::class, 'restore'])->name('restore');
            Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('delete');
            Route::get('/status/{id}', [UserController::class, 'status'])->name('status');
        });
        Route::resource('user', UserController::class);

        // Menu Routes
      Route::prefix('menu')->group(function () {
    Route::get('/trash', [MenuController::class, 'trash'])->name('menu.trash');
    Route::post('/restore/{id}', [MenuController::class, 'restore'])->name('menu.restore');
    Route::delete('/force-delete/{id}', [MenuController::class, 'forceDelete'])->name('menu.forceDelete');
    Route::get('/status/{id}', [MenuController::class, 'status'])->name('menu.status');
});
Route::resource('menu', MenuController::class);


        // Order Routes
        Route::prefix('order')->group(function () {
            Route::get('/trash', [OrderController::class, 'trash'])->name('order.trash');
            Route::post('/restore/{order}', [OrderController::class, 'restore'])->name('order.restore');
            Route::delete('/delete/{order}', [OrderController::class, 'delete'])->name('order.delete');
            Route::get('/status/{order}', [OrderController::class, 'status'])->name('order.status');
        });
        Route::resource('order', OrderController::class);
    });
});
