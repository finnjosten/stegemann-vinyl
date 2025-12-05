<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

Route::get( '/pages/show/{identifier}',     [PageController::class, 'show']     )->name('api.pages.show');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get( '/pages/index',             [PageController::class, 'index']    )->name('api.pages.index');
    Route::post('/pages/store',             [PageController::class, 'store']    )->name('api.pages.store');
    Route::post('/pages/update/{id}',       [PageController::class, 'update']   )->name('api.pages.update');
    Route::post('/pages/destroy/{id}',      [PageController::class, 'destroy']  )->name('api.pages.destroy');
});