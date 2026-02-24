<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Product Builder Demo
|--------------------------------------------------------------------------
| Visit /products/create to see the 4-step Builder pattern in action.
*/
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');
