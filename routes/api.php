<?php

use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\ProductApiController;
use App\Http\Controllers\Api\V1\QuoteApiController;
use App\Http\Controllers\Api\V1\YCloudWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['throttle:api_v1'])->group(function () {
    Route::post('/webhooks/ycloud', [YCloudWebhookController::class, 'handle'])->name('api.v1.webhooks.ycloud');

    Route::middleware(['api.key'])->group(function () {
        Route::get('/products/search', [ProductApiController::class, 'search'])->name('api.v1.products.search');
        Route::get('/products/{sku}', [ProductApiController::class, 'show'])->name('api.v1.products.show');
        Route::post('/orders', [OrderApiController::class, 'store'])->name('api.v1.orders.store');
        Route::post('/quotes', [QuoteApiController::class, 'store'])->name('api.v1.quotes.store');
    });
});
