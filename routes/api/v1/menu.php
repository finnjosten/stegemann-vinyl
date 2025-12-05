<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;

Route::get( '/menus/index',             [MenuController::class, 'index']    )->name('api.menus.index');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get( '/menus/show/{id}',     [MenuController::class, 'show']     )->name('api.menus.show');
    Route::post('/menus/store',         [MenuController::class, 'store']    )->name('api.menus.store');
    Route::post('/menus/update/{id}',   [MenuController::class, 'update']   )->name('api.menus.update');
    Route::post('/menus/destroy/{id}',  [MenuController::class, 'destroy']  )->name('api.menus.destroy');
});