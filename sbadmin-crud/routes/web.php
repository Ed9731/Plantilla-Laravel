<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::resource('products', ProductController::class)->middleware('auth');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::view('/snake', 'snake')->name('snake');


Route::resource('products', ProductController::class);

Route::middleware('auth')->group(function () {
    Route::resource('sellers', SellerController::class);
    Route::resource('customers', CustomerController::class);

    Route::resource('sales', SaleController::class)->except(['show']);

    Route::patch('sales/{sale}/void', [SaleController::class,'void'])->name('sales.void');
});