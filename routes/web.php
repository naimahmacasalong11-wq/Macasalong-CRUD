<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('products', ProductController::class);
Route::resource('orders', OrderController::class);
Route::resource('order-items', OrderItemController::class);


Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
    ->name('orders.cancel');