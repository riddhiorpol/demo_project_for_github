<?php

use App\Http\Controllers\Api\Admin\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('admin')->group(function() {
    Route::get('vendors', [VendorController::class, 'index']);
});
