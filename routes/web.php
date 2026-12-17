<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::put('/products/{products}', [ProductController::class, 'update'])->name('products.update');

Route::get('/products/{products}/edit', [ProductController::class, 'edit'])->name('products.edit');

Route::delete('/products/{products}', [ProductController::class, 'destroy'])->name('products.destroy');
