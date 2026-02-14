<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| 注文フロー
|--------------------------------------------------------------------------
*/

// 注文フォーム表示
Route::get('/order', [OrderController::class, 'showForm'])
    ->name('order.form');

// 注文内容送信（商品・受取日）
Route::post('/order', [OrderController::class, 'store'])
    ->name('order.store');

// 注文内容確認
Route::post('/order/confirm', [OrderController::class, 'confirm'])
    ->name('order.confirm');

// 注文確定
Route::post('/order/complete', [OrderController::class, 'complete'])
    ->name('order.complete');
