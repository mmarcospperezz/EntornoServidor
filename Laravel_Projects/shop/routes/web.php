<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public index (now protected below)

//AUTENTICACION
//Rutas sin autenticación
Route::middleware(['guest'])->group(function(){
    //---
});

//Rutas con autenticación
Route::middleware(['auth'])->group(function(){
    // Rutas protegidas - solo usuarios autenticados
    // Home (protegida)
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/client/create', [ClientController::class, 'create'])->name('client.create');
    Route::post('/client', [ClientController::class, 'store'])->name('client.store');
    Route::delete('/client/{id}', [ClientController::class, 'destroy'])->name('client.destroy');

    Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::delete('/order/{order}', [OrderController::class, 'destroy'])->name('order.destroy');

    // Product search (solo autenticados)
    Route::get('/product/search', [ProductController::class, 'search'])->name('product.search.form');
    Route::post('/product/search', [ProductController::class, 'searchPost'])->name('product.search');
    Route::get('logout', function(){
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/')-> with('success', 'Sesión cerrada correctamente.');
    })->name('logout');
});