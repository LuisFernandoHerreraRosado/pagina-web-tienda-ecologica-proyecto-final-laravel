<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/somos', [HomeController::class, 'somos'])->name('somos');
Route::get('/politicas', [HomeController::class, 'politicas'])->name('politicas');

Route::get('/tienda', [ProductController::class, 'index'])->name('tienda');
Route::get('/producto/{id}', [ProductController::class, 'show'])->name('producto.show');

Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
Route::post('/carrito/eliminar', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order/place', [OrderController::class, 'place'])->name('order.place');
Route::get('/payment/success', [OrderController::class, 'success'])->name('payment.success');

Route::get('/contacto', [ContactController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactController::class, 'send'])->name('contacto.send');
