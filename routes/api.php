<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\StockHistoryController; // 1. TAMBAHKAN IMPORT INI

Route::apiResource('items', ItemController::class);
Route::apiResource('categories', CategoryController::class);

// 2. TAMBAHKAN ROUTE UNTUK STOCK IN DI SINI
Route::post('/stock-in', [StockHistoryController::class, 'store']);
Route::post('/stock-out', [StockHistoryController::class, 'stockOut']);
Route::get('/stock-history', [StockHistoryController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);