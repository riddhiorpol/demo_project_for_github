<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.overview')->name('dashboard');
    Route::view('/products', 'admin.products')->name('products');
    Route::view('/vendors', 'admin.vendors')->name('vendors');
    Route::view('/orders', 'admin.orders')->name('orders');
    Route::view('/history', 'admin.history')->name('history');
    Route::view('/profile', 'admin.profile')->name('profile');
});

Route::middleware('auth')->group(function () {
    Route::resource('vendor', VendorController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
