<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConfiguratorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\TestDriveController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/lineup', [PageController::class, 'lineup'])->name('lineup');
Route::get('/lineup/{slug}', [PageController::class, 'car'])->name('car.show');

Route::get('/configurator', [ConfiguratorController::class, 'show'])->name('configurator');
Route::post('/configurator', [ConfiguratorController::class, 'store'])->name('configurator.store');

Route::get('/test-drive', [TestDriveController::class, 'create'])->name('test-drive.create');
Route::post('/test-drive', [TestDriveController::class, 'store'])->name('test-drive.store');
Route::get('/test-drive/success/{booking}', [TestDriveController::class, 'success'])->name('test-drive.success');

Route::get('/store', [StoreController::class, 'index'])->name('store.index');
Route::get('/store/{slug}', [StoreController::class, 'show'])->name('store.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{key}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/{order}', [CheckoutController::class, 'confirmation'])->name('order.show');
