<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\DailyUsageController;
use App\Http\Controllers\ItemRequestController;

Route::get('/', function () {
    return view('welcome');
});

// Item routes
Route::resource('items', ItemController::class);

// Stock Entry routes
Route::resource('stock-entries', StockEntryController::class);

// Daily Usage routes
Route::resource('daily-usages', DailyUsageController::class);

// Item Request routes
Route::resource('item-requests', ItemRequestController::class);