<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;


Route::apiResource('products', ProductController::class);
Route::apiResource('customers', CustomerController::class);
Route::apiResource('orders', OrderController::class)
    ->only([
        'index',
        'store',
        'show'
    ]);

Route::put(
    'orders/{order}/status',
    [OrderController::class, 'updateStatus']
);

Route::apiResource('dispatches', DispatchController::class)
    ->only([
        'index',
        'store',
        'show'
    ]);

Route::put(
    'dispatches/{dispatch}/status',
    [DispatchController::class, 'updateStatus']
);

Route::get(
    'dispatches/{dispatch}/route',
    [RouteController::class, 'showByDispatch']
);

Route::post(
    'dispatches/{dispatch}/route',
    [RouteController::class, 'store']
);

Route::put(
    'routes/{route}/stops/{stop}',
    [RouteController::class, 'updateStop']
);

Route::get(
    'dashboard',
    [DashboardController::class, 'index']
);

Route::get(
    'categories',
    [CategoryController::class, 'index']
);