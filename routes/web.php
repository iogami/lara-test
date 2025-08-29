<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Административные маршруты
Route::middleware('auth')->group(function () {
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::post('/admin/reports/save', [AdminController::class, 'saveReport'])->name('admin.reports.save');

    // Только для администраторов
    Route::middleware('admin')->group(function () {
        Route::get('/admin/reports_total', [AdminController::class, 'reportsTotal'])->name('admin.reports_total');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users/save', [AdminController::class, 'saveUser'])->name('admin.users.save');
        Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    });
});
