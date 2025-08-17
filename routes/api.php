<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\isUserAuth;
use App\Http\Middleware\isAdmin;
use App\Http\Controllers\ProductController;

// PUBLIC ROUTES

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


// PRIVATE ROUTES

Route::middleware([isUserAuth::class])->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout');
        Route::get('me', 'getUser');
    });

    Route::get('products', [ProductController::class, 'getProducts']);

    Route::middleware([isAdmin::class])->group(function () {
        Route::controller(ProductController::class)->group(function () {
        Route::post('products', 'addProduct');
        Route::get('products/{id}', 'getProductByID');
        Route::patch('products/{id}', 'updateProduct');
        Route::delete('products/{id}', 'deleteProductByID');
        });
    });

});



