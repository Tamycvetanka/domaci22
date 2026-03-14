<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;

Route::get('/', [HomepageController::class, 'index'])->name('home');

Route::prefix('products')
    ->name('products.')
    ->controller(HomepageController::class)
    ->group(function () {

        Route::get('/', 'allProducts')->name('all');

        Route::get('/create', 'createProduct')->name('create');

        Route::post('/store', 'storeProduct')->name('store');

        Route::get('/{id}', 'singleProduct')->name('single');

        Route::get('/delete/{id}', 'deleteProduct')->name('delete');

    });
