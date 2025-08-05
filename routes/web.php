<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return redirect('/products');
    });

    Route::get('/products', [ProductController::class, 'index'])->name('index');
    Route::post('/products', [ProductController::class, 'store'])->name('store');
    Route::get('/store', fn() => view('store'));

