<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MediaController;

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get  ('media/index',         [MediaController::class, 'index']   )->name('api.media.index');
    Route::get  ('media/show/{id}',     [MediaController::class, 'show']    )->name('api.media.show');
    Route::post ('media/store',         [MediaController::class, 'store']   )->name('api.media.store');
    Route::post ('media/update/{id}',   [MediaController::class, 'update']  )->name('api.media.update');
    Route::post ('media/destroy/{id}',  [MediaController::class, 'destroy'] )->name('api.media.destroy');
});
