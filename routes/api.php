<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\SalesOrdersController;
use App\Http\Controllers\SalesOrderItemsController;
use App\Http\Controllers\PosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1/')->group(function () {
    Route::prefix('customer/')->group(function () {
        Route::controller(CustomersController::class)->group(function () {
            Route::post('add', 'store');
            Route::put('update/{id}', 'update');
        });
    });
    
    Route::prefix('sales/')->group(function () {
        Route::controller(SalesOrdersController::class)->group(function () {
            Route::controller(SalesOrderItemsController::class)->group(function () {
                Route::post('orders/items/add', 'store');
            });
            
            Route::post('orders/add', 'store');
        });
    });
    Route::prefix('pos/')->group(function () {
        Route::controller(PosController::class)->group(function () {
            Route::post('recent-years', 'recentYearsReport');
            Route::post('monthly', 'monthlyReport');
            Route::post('current', 'currentMonthReportHandler');
        });
    });

    Route::get('welcome', function(){
        return response()->json([
            'message' => 'api works.',
            'code' => 200
        ], 200);
    });
});