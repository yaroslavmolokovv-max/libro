<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookAdminController;
use App\Http\Controllers\Admin\ReservationAdminController;
use App\Http\Controllers\Admin\UserAdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/book/{book}', [BookController::class, 'show'])->name('book.show');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');   
     Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/{book}', [CartController::class, 'store'])->name('cart.add');
    Route::delete('/cart/{item}', [CartController::class, 'destroy'])->name('cart.remove');

    Route::post('/account/reservations/{r}/cancel', [AccountController::class, 'cancel'])->name('account.cancel');

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/reservations', [AccountController::class, 'reservations'])->name('reservations');
        Route::get('/history', [AccountController::class, 'history'])->name('history');
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    });
});

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/books', [BookAdminController::class, 'index'])->name('books');
    Route::post('/books', [BookAdminController::class, 'store'])->name('books.store');
    Route::put('/books/{book}', [BookAdminController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookAdminController::class, 'destroy'])->name('books.destroy');
    Route::get('/reservations', [ReservationAdminController::class, 'index'])->name('reservations');
    Route::post('/reservations/{r}/issue', [ReservationAdminController::class, 'issue'])->name('reservations.issue');
    Route::post('/reservations/{r}/reject', [ReservationAdminController::class, 'reject'])->name('reservations.reject');
    Route::get('/users', [UserAdminController::class, 'index'])->name('users');
    Route::patch('/users/{user}/role', [UserAdminController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [UserAdminController::class, 'destroy'])->name('users.destroy');
    Route::post('/reservations/{r}/return', [ReservationAdminController::class, 'return'])->name('reservations.return');
});
require __DIR__.'/auth.php';