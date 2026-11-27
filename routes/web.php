<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---------- Login and logout ----------
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// ---------- Everything below needs a logged in user ----------
Route::middleware('auth')->group(function () {

    // Data that every staff member can read (the JavaScript files fetch these)
    Route::get('/visits', [VisitController::class, 'index']);
    Route::get('/residents', [ResidentController::class, 'index']);

    // Security guard only
    Route::middleware(RoleMiddleware::class . ':guard')->group(function () {
        Route::view('/guard', 'guard');
        Route::post('/visits', [VisitController::class, 'store']);
        Route::post('/visits/{visit}/checkout', [VisitController::class, 'checkout']);
    });

    // Manager and administrator
    Route::middleware(RoleMiddleware::class . ':manager,admin')->group(function () {
        Route::view('/manager', 'manager');
    });

    // Administrator only
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::view('/admin', 'admin');

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);

        Route::post('/residents', [ResidentController::class, 'store']);
        Route::delete('/residents/{resident}', [ResidentController::class, 'destroy']);
    });
});
