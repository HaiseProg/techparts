<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productcontroller;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
})->name('home');

// Product Routes
Route::get('/product/view', [productcontroller::class, 'index'])->name('product.view');
Route::get('/productview', [productcontroller::class, 'manage_product'])->name('product.list');
Route::get('/products/add', [productcontroller::class, 'product_create'])->name('product.create');
Route::post('/product/add', [productcontroller::class, 'product_save'])->name('product.save');
Route::get('/product/{product_id}/edit', [productcontroller::class, 'product_edit'])
    ->name('product.edit');
Route::put('/product/{product_id}/update', [productcontroller::class, 'product_update'])
    ->name('product.update');
Route::delete('/product/{product_id}', [productcontroller::class, 'product_delete'])
    ->name('product.delete');
Route::get('/products/pdf', [productcontroller::class, 'downloadPDF'])->name('products.pdf');

// Transaction Routes
Route::get('/transactions', [TransactionController::class, 'index'])->name('transaction.list');
Route::get('/transaction/{transaction_id}', [TransactionController::class, 'show'])->name('transaction.view');
Route::post('/transaction/create', [TransactionController::class, 'store'])->name('transaction.store');
Route::put('/transaction/{transaction_id}/status', [TransactionController::class, 'updateStatus'])->name('transaction.update-status');
