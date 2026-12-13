<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/language/{locale}', function ($locale) {
    if (! in_array($locale, ['id', 'en'])) {
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/profile', [ProfileController::class, 'edit']);
    Route::put('/profile/update', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);

    Route::middleware('role:pembeli')->group(function () {
        Route::get('/order/create/{menu_id}', [OrderController::class, 'create']);
        Route::post('/order/process', [OrderController::class, 'process']);

        Route::get('/order', [OrderController::class, 'index']);

        Route::put('/order/cancel/{id}', [OrderController::class, 'cancel']);
    });

    Route::middleware('role:penjual')->group(function () {
        Route::get('/menu/create', [MenuController::class, 'create']);
        Route::post('/menu/process', [MenuController::class, 'process']);

        Route::get('/menu', [MenuController::class, 'index']);

        Route::get('/menu/edit/{id}', [MenuController::class, 'edit']);
        Route::put('/menu/update', [MenuController::class, 'update']);

        Route::delete('/menu/delete/{id}', [MenuController::class, 'delete']);

        Route::get('/order/incoming', [OrderController::class, 'incoming']);
        Route::put('/order/pickup/{id}', [OrderController::class, 'pickup']);
        Route::put('/order/reject/{id}', [OrderController::class, 'reject']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/report', [ReportController::class, 'index']);

        Route::get('/store/create', [StoreController::class, 'create']);
        Route::post('/store/process', [StoreController::class, 'process']);
        Route::get('/store', [StoreController::class, 'index']);
        Route::get('/store/edit/{id}', [StoreController::class, 'edit']);
        Route::put('/store/update', [StoreController::class, 'update']);
        Route::delete('/store/delete/{id}', [StoreController::class, 'delete']);

        Route::get('/category/create', [CategoryController::class, 'create']);
        Route::post('/category/process', [CategoryController::class, 'process']);
        Route::get('/category', [CategoryController::class, 'index']);
        Route::get('/category/edit/{id}', [CategoryController::class, 'edit']);
        Route::put('/category/update', [CategoryController::class, 'update']);
        Route::delete('/category/delete/{id}', [CategoryController::class, 'delete']);

        Route::get('/user/create', [UserController::class, 'create']);
        Route::post('/user/process', [UserController::class, 'process']);
        Route::get('/user', [UserController::class, 'index']);
        Route::get('/user/edit/{id}', [UserController::class, 'edit']);
        Route::put('/user/update', [UserController::class, 'update']);
        Route::delete('/user/delete/{id}', [UserController::class, 'delete']);
    });
});
