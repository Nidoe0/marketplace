<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/vendor/dashboard', [DashboardController::class, 'index']);
Route::get('/vendor/products', [ProductController::class, 'index']);
Route::get('/vendor/orders', [OrderController::class, 'index']);

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
});
