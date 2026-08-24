<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\SearchController;


Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');

    Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
        ->name('admin.password.request');

    Route::post('/admin/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('admin.password.email');

    Route::get('/admin/reset-password/{token}', [AuthController::class, 'showResetForm'])
        ->name('admin.password.reset');

    Route::post('/admin/reset-password', [AuthController::class, 'resetPassword'])
        ->name('admin.password.update');

});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');


Route::middleware('admin')->group(function () {

    Route::view('/admin', 'admin.dashboard')
        ->name('dashboard');

    Route::resource('categories', CategoryController::class);

    Route::get('/support', [SupportController::class, 'index'])
        ->name('support.index');

    Route::post('/support', [SupportController::class, 'store'])
        ->name('support.store');

    Route::put('/support/{supportTicket}', [SupportController::class, 'update'])
        ->name('support.update');

    // Search
    Route::get('/search', [SearchController::class, 'index'])
        ->name('admin.search');

});