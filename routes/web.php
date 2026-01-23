<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;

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

// Maintenance mode

if(env('SETTING_MAINTENANCE')) {
    Route::view('/', 'pages.maintenance')->name('maintenance');
}

// Normal mode
Route::redirect('/redirect/home', '/', 301)->name('redirect.home');

// Contact pages
Route::view('/contact', 'pages.contact')->name('pages.contact');
Route::post('/contact', [ContactController::class, 'store'])->name('pages.contact.add');

Route::post('/order', [OrderController::class, 'storePublic'])->name('pages.order.store');

// All other routes should be defined before this point

include __DIR__.'/auth.php';
include __DIR__.'/account.php';
include __DIR__.'/api.php';

Route::view('/products', 'pages.products.index')->name('products.index');
Route::view('/products/{product:id}', 'pages.products.detail')->name('products.detail');

Route::view('/cart', 'pages.cart')->name('pages.cart');
Route::view('/order', 'pages.order')->name('pages.order');

// Dynamic pages route - catches any route that hasn't been matched by previous routes
Route::get('/{slug?}', [App\Http\Controllers\PageController::class, 'show'])
    ->where('slug', '^(?!dashboard|api|auth|account)(.*)?$')
    ->name('page.show');