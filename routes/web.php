<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DishController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DiningTableController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\BookingController;

// Públic
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/carta', [MenuController::class, 'index'])->name('menu');
Route::get('/reserves/nova', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/reserves', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/reserves/{reservation:locator}', [BookingController::class, 'show'])->name('bookings.show');
Route::get('/les-meves-reserves', [BookingController::class, 'mine'])->middleware('auth')->name('bookings.mine');


// Només visitants (sense sessió)
Route::middleware('guest')->group(function () {
    Route::get('/registre', [RegisterController::class, 'create'])->name('register');
    Route::post('/registre', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Qualsevol usuari identificat
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    
});

// Només administradors
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('dishes', DishController::class)->except('show');
        Route::resource('clients', ClientController::class)->only(['index', 'edit', 'update', 'destroy']);
        Route::resource('tables', DiningTableController::class)->except('show');
        Route::resource('shifts', ShiftController::class)->except('show');
    });
