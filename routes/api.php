<?php

use App\Http\Controllers\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/product-list', [ProductApiController::class, 'index']);