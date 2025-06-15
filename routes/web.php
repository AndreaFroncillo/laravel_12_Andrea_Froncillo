<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductUserController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/chi-siamo', [PublicController::class, 'aboutus'])->name('aboutus');

// Product Controller
Route::get('/product', [ProductController::class, 'product'])->name('product');
Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');

// ProductUser Controller
Route::get('/product/user/create', [ProductUserController::class, 'create'])->name('product_users.create')->middleware('auth');
Route::post('product/user/store', [ProductUserController::class, 'store'])->name('product_users.store')->middleware('auth');
Route::get('/product/user/index', [ProductUserController::class, 'index'])->name('product_users.index')->middleware('auth');
Route::get('/product/user/show/{productUser}', [ProductUserController::class, 'show'])->name('product_users.show')->middleware('auth');

Route::get('/product/user/edit/{productUser}', [ProductUserController::class, 'edit'])->name('product_users.edit')->middleware('auth');
Route::put('/product/user/update/{productUser}', [ProductUserController::class, 'update'])->name('product_users.update')->middleware('auth');

Route::delete('/product/user/delete/{productUser}', [ProductUserController::class, 'destroy'])->name('product_users.delete')->middleware('auth');