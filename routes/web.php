<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\KategoriController;
use App\Http\Controllers\Backend\MenuController as BackendMenuController;
use App\Http\Controllers\Backend\OrderController as BackendOrderController;
use App\Http\Controllers\Backend\ProfileController as BackendProfileController;
use App\Http\Controllers\Backend\StaffController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Frontend public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/qris/scan', [OrderController::class, 'qrisScan'])->name('qris.scan');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/backend/login', [AuthController::class, 'showLogin'])->name('backend.login');
Route::post('/backend/logout', [AuthController::class, 'logoutBackend'])->name('backend.logout');

// Authenticated customer routes
Route::middleware('auth:web')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::match(['get', 'post'], '/orders/review', [OrderController::class, 'review'])->name('orders.review');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/confirm/{order}', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::get('/orders/{order}/status', [OrderController::class, 'statusJson'])->name('orders.status');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin redirect alias
Route::redirect('/admin', '/backend/beranda');

// Authenticated staff/admin backend routes (Pertemuan 5-12)
Route::prefix('backend')->name('backend.')->middleware('auth:staff')->group(function () {
    Route::get('/beranda', [DashboardController::class, 'index'])->name('beranda');

    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('menu', BackendMenuController::class);
    Route::patch('menu/{menu}/popular', [BackendMenuController::class, 'togglePopular'])->name('menu.togglePopular');

    Route::get('order', [BackendOrderController::class, 'index'])->name('order.index');
    Route::get('order/{order}', [BackendOrderController::class, 'show'])->name('order.show');
    Route::patch('order/{order}/status', [BackendOrderController::class, 'updateStatus'])->name('order.updateStatus');
    Route::patch('order/{order}/payment', [BackendOrderController::class, 'updatePaymentStatus'])->name('order.updatePaymentStatus');

    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user', [UserController::class, 'store'])->name('user.store');
    Route::get('user/{email}/edit', [UserController::class, 'edit'])->where('email', '.*')->name('user.edit');
    Route::put('user/{email}', [UserController::class, 'update'])->where('email', '.*')->name('user.update');
    Route::delete('user/{email}', [UserController::class, 'destroy'])->where('email', '.*')->name('user.destroy');

    Route::resource('staff', StaffController::class)->except(['show']);

    Route::get('profile', [BackendProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [BackendProfileController::class, 'update'])->name('profile.update');

    // Pertemuan 12: Laporan Data Master & Pesanan
    Route::get('laporan/formuser', [UserController::class, 'formUser'])->name('laporan.formuser');
    Route::match(['get', 'post'], 'laporan/cetakuser', [UserController::class, 'cetakUser'])->name('laporan.cetakuser');
    Route::get('laporan/formmenu', [BackendMenuController::class, 'formMenu'])->name('laporan.formmenu');
    Route::match(['get', 'post'], 'laporan/cetakmenu', [BackendMenuController::class, 'cetakMenu'])->name('laporan.cetakmenu');
    Route::get('laporan/formorder', [BackendOrderController::class, 'formOrder'])->name('laporan.formorder');
    Route::match(['get', 'post'], 'laporan/cetakorder', [BackendOrderController::class, 'cetakOrder'])->name('laporan.cetakorder');
});
