<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::get('/redirect/account',     fn() => redirect()->route('dashboard.main'));
Route::get('/redirect/profile',     fn() => redirect()->route('profile'));

Route::get('/email/verify/{id}/{hash}', [VerifyController::class, 'verify'])->middleware('signed')->name('verification.verify');

// Authenticated stuff (should not be turned off with normal maintenance mode only full lock down)
Route::group(['middleware' => 'auth'], function () {

    Route::get('/dash/', fn() => redirect()->route('dashboard.main') );
    Route::get('/dashboard/', fn() => redirect()->route('dashboard.main') );

    Route::get('/email/verify', [VerifyController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verification-notification', [VerifyController::class, 'send'])->name('verification.send');

    // Add a prefix
    Route::group(['prefix' => vlxGetAuthUrl()], function() {
        // Logout
        // Post only for safety
        Route::get( '/logout', [AuthController::class, 'logout'])->name('logout.get');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    // Add a prefix
    Route::group(['prefix' => vlxGetAccountUrl()], function() {

        // Dashboard
        //Route::view('/', 'pages.account.dashboard')->name('dashboard.main');
        Route::get('/', fn() => redirect()->route('profile') )->name('dashboard.main');

        // Profile
        Route::get( '/profile',             [ProfileController::class, 'show']      )->name('profile');

        // Users form endpoints
        Route::get( '/profile/edit',        [ProfileController::class, 'edit']      )->name('profile.edit');    //FE
        Route::post('/profile/edit',        [ProfileController::class, 'update']    )->name('profile.update');  //BE

        Route::get( '/profile/delete',      [ProfileController::class, 'trash']     )->name('profile.trash');   //FE
        Route::post('/profile/delete',      [ProfileController::class, 'destroy']   )->name('profile.destroy'); //BE



        // Users
        Route::get( '/users',               [UserController::class, 'index']    )->name('dashboard.users');

        // Users form endpoints
        Route::get( '/users/create',        [UserController::class, 'create']   )->name('dashboard.users.create');   //FE
        Route::post('/users/create',        [UserController::class, 'store']    )->name('dashboard.users.store');    //BE

        Route::get( '/users/update/{user}', [UserController::class, 'edit']     )->name('dashboard.users.edit');     //FE
        Route::post('/users/update/{user}', [UserController::class, 'update']   )->name('dashboard.users.update');   //BE

        Route::get( '/users/delete/{user}', [UserController::class, 'trash']    )->name('dashboard.users.trash');    //FE
        Route::post('/users/delete/{user}', [UserController::class, 'destroy']  )->name('dashboard.users.delete');   //BE



        // Roles
        Route::get( '/roles',               [RoleController::class, 'index']    )->name('dashboard.roles');

        // Roles form endpoints
        Route::get( '/roles/create',        [RoleController::class, 'create']   )->name('dashboard.roles.create');   //FE
        Route::post('/roles/create',        [RoleController::class, 'store']    )->name('dashboard.roles.store');    //BE

        Route::get( '/roles/update/{role}', [RoleController::class, 'edit']     )->name('dashboard.roles.edit');     //FE
        Route::post('/roles/update/{role}', [RoleController::class, 'update']   )->name('dashboard.roles.update');   //BE

        Route::get( '/roles/delete/{role}', [RoleController::class, 'trash']    )->name('dashboard.roles.trash');    //FE
        Route::post('/roles/delete/{role}', [RoleController::class, 'destroy']  )->name('dashboard.roles.delete');   //BE


        // Roles
        Route::get( '/media',               [MediaController::class, 'index']    )->name('dashboard.media');

        // Roles form endpoints
        Route::get( '/media/create',        [MediaController::class, 'create']   )->name('dashboard.media.create');   //FE
        Route::post('/media/create',        [MediaController::class, 'store']    )->name('dashboard.media.store');    //BE

        Route::get( '/media/update/{media}',[MediaController::class, 'edit']     )->name('dashboard.media.edit');     //FE
        Route::post('/media/update/{media}',[MediaController::class, 'update']   )->name('dashboard.media.update');   //BE

        Route::get( '/media/delete/{media}',[MediaController::class, 'trash']    )->name('dashboard.media.trash');    //FE
        Route::post('/media/delete/{media}',[MediaController::class, 'destroy']  )->name('dashboard.media.delete');   //BE



        // Pages
        Route::get( '/pages',               [PageController::class, 'index']    )->name('dashboard.pages');

        // Pages form endpoints
        Route::get( '/pages/create',        [PageController::class, 'create']   )->name('dashboard.pages.create');  //FE
        Route::post('/pages/create',        [PageController::class, 'store']    )->name('dashboard.pages.store');   //BE

        Route::get( '/pages/update/{id}',   [PageController::class, 'edit']     )->name('dashboard.pages.edit');    //FE
        Route::post('/pages/update/{id}',   [PageController::class, 'update']   )->name('dashboard.pages.update');  //BE

        Route::get( '/pages/delete/{id}',   [PageController::class, 'trash']    )->name('dashboard.pages.trash');   //FE
        Route::post('/pages/delete/{id}',   [PageController::class, 'destroy']  )->name('dashboard.pages.delete');  //BE



        // Menus
        Route::get( '/menus',               [MenuController::class, 'index']    )->name('dashboard.menus');

        // Menus form endpoints
        Route::get( '/menus/create',        [MenuController::class, 'create']   )->name('dashboard.menus.create');  //FE
        Route::post('/menus/create',        [MenuController::class, 'store']    )->name('dashboard.menus.store');   //BE

        Route::get( '/menus/update/{id}',   [MenuController::class, 'edit']     )->name('dashboard.menus.edit');    //FE
        Route::post('/menus/update/{id}',   [MenuController::class, 'update']   )->name('dashboard.menus.update');  //BE

        Route::get( '/menus/delete/{id}',   [MenuController::class, 'trash']    )->name('dashboard.menus.trash');   //FE
        Route::post('/menus/delete/{id}',   [MenuController::class, 'destroy']  )->name('dashboard.menus.delete');  //BE



        // Products
        Route::get( '/products',                [ProductController::class, 'index']     )->name('dashboard.products');

        // Products form endpoints
        Route::get( '/products/create',         [ProductController::class, 'create']    )->name('dashboard.products.create');  //FE
        Route::post('/products/create',         [ProductController::class, 'store']     )->name('dashboard.products.store');   //BE

        Route::get( '/products/update/{id}',    [ProductController::class, 'edit']      )->name('dashboard.products.edit');    //FE
        Route::post('/products/update/{id}',    [ProductController::class, 'update']    )->name('dashboard.products.update');  //BE

        Route::get( '/products/delete/{id}',    [ProductController::class, 'trash']     )->name('dashboard.products.trash');   //FE
        Route::post('/products/delete/{id}',    [ProductController::class, 'destroy']   )->name('dashboard.products.delete');  //BE



        // Orders
        Route::get( '/orders',                  [OrderController::class, 'index']   )->name('dashboard.orders');
        Route::get( '/orders/show/{id}',        [OrderController::class, 'show']    )->name('dashboard.orders.show');  //FE

        // Orders form endpoints
        Route::get( '/orders/create',           [OrderController::class, 'create']  )->name('dashboard.orders.create');  //FE
        Route::post('/orders/create',           [OrderController::class, 'store']   )->name('dashboard.orders.store');   //BE

        Route::get( '/orders/update/{id}',      [OrderController::class, 'edit']    )->name('dashboard.orders.edit');    //FE
        Route::post('/orders/update/{id}',      [OrderController::class, 'update']  )->name('dashboard.orders.update');  //BE

        Route::get( '/orders/delete/{id}',      [OrderController::class, 'trash']   )->name('dashboard.orders.trash');   //FE
        Route::post('/orders/delete/{id}',      [OrderController::class, 'destroy'] )->name('dashboard.orders.delete');  //BE


        // Contact
        Route::view('/contact', 'pages.account.contact.index')->name('dashboard.contact');

        // Contact form endpoints
        Route::get( '/contact/view/{contact}',      [ContactController::class, 'view']      )->name('dashboard.contact.view');      //FE

        Route::get( '/contact/delete/{contact}',    [ContactController::class, 'trash']     )->name('dashboard.contact.trash');     //FE
        Route::post('/contact/delete/{contact}',    [ContactController::class, 'destroy']   )->name('dashboard.contact.delete');    //BE
    });
});
