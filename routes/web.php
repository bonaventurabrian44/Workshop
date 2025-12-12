<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;

/* PUBLIC PAGES */

Route::get('/', [HomeController::class, 'index'])->name('index.page');

Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::get('/product', [ProdukController::class, 'showProductPage'])->name('product.page');
Route::get('/productdetail/{id}', [ProdukController::class, 'showDetail'])->name('productdetail.page');

// CART (butuh login)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.page');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/item/{id}', [CartController::class, 'delete'])->name('cart.delete');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
});

/* REGISTER */
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.page');
Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

/* LOGIN */
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.page');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* GOOGLE LOGIN */
Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback'])->name('google.callback');

/* EMAIL VERIFICATION */
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->middleware(['auth', 'throttle:1,1'])->name('verification.resend');
});

/* ADMIN */
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.page');

    Route::get('/admin/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/admin/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/admin/produk/store', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/admin/produk/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/admin/produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/admin/produk/delete/{id}', [ProdukController::class, 'delete'])->name('produk.delete');

    Route::delete('/admin/produk/image/{id}', [ProdukController::class, 'deleteImage'])->name('produk.image.delete');
});

/* EMAIL VERIFIED ONLY */
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', function () {
        return "Checkout hanya untuk email terverifikasi!";
    });
});

Route::middleware(['auth'])->group(function () {
    Route::view('/checkout', 'checkout')->name('checkout.page');
});

/* USER */
Route::middleware(['auth'])->group(function () {
    Route::view('/user', 'user')->name('user.page');

    // SIMPAN
    Route::post('/user/address/save', [UserController::class, 'saveAddress'])->name('user.address.save');

    // LIST
    Route::get('/user/address/list', function() {
    return view('user.address-list');
    })->name('user.address.list');

    // UPDATE
    Route::post('/user/address/update/{id}', [UserController::class, 'updateAddress'])->name('user.address.update');

    Route::get('/user/address/get/{id}', [UserController::class, 'getAddress']);

    // DELETE
    Route::delete('/user/address/delete/{id}', [UserController::class, 'deleteAddress'])->name('user.address.delete');
});


Route::post('/user/change-password', [UserController::class, 'changePassword'])->middleware('auth')->name('user.changePassword');

// Route::get('/ajax/search-products', [ProductController::class, 'ajaxSearch']);


// CHECKOUT
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.page');
    Route::post('/checkout/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
});

// Route::post('/checkout/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');


// Route::get('/user/address/get/{id}', function($id){
//     return \App\Models\Address::findOrFail($id);
// })->middleware('auth');

Route::get('/invoice/{id}', [InvoiceController::class, 'show'])
    ->middleware('auth')
    ->name('invoice.show');