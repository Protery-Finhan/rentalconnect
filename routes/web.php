<?php

use App\Http\Controllers\Admin\PropertyApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/search', [HomeController::class,'search'])->name('properties.search');
Route::get('/properties/{property}', [PropertyController::class, 'show'])
    ->whereNumber('property')
    ->name('properties.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::resource('properties', PropertyController::class)->except(['show','index']);
    Route::get('/my-properties', [PropertyController::class,'index'])->name('properties.mine');

    Route::get('/favorites', [FavoriteController::class,'index'])->name('favorites.index');
    Route::post('/favorites/{property}', [FavoriteController::class,'store'])->name('favorites.store');
    Route::delete('/favorites/{property}', [FavoriteController::class,'destroy'])->name('favorites.destroy');

    Route::get('/inquiries', [InquiryController::class,'index'])->name('inquiries.index');
    Route::post('/properties/{property}/inquiries', [InquiryController::class,'store'])->name('inquiries.store');
    Route::patch('/inquiries/{inquiry}', [InquiryController::class,'update'])->name('inquiries.update');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/properties', [PropertyApprovalController::class,'index'])->name('properties.index');
        Route::patch('/properties/{property}', [PropertyApprovalController::class,'update'])->name('properties.update');
    });
});

require __DIR__.'/auth.php';
