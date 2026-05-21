<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\GuestDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ManagerDashboardController;

Route::get('/', [MenuItemController::class, 'home'])->name('home');


Route::post('/menu', [MenuItemController::class, 'store'])->name('menuitems.store');

Route::get('/view', [MenuItemController::class, 'view'])->name('menuitems.view');
Route::get('/list', [MenuItemController::class, 'list'])->name('menuitems.list');
Route::post('/delete', [MenuItemController::class, 'delete'])->name('menu.delete');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
Route::get('/guest/dashboard', [GuestDashboardController::class, 'index'])->name('guest.dashboard');


Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::post('/orders', [OrderController::class, 'store'])->middleware('auth')->name('orders.store');

Route::resource('menu-items', MenuItemController::class)->middleware('auth');
