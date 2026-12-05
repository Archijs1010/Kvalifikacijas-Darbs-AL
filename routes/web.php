<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportSalesController;
use App\Http\Controllers\ImportSkinSalesController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TrackedSkinController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('/skins', [TrackedSkinController::class, 'index'])->name('skins.index');
Route::post('/skins', [TrackedSkinController::class, 'store'])->name('skins.store');
Route::get('/skins/{skin}/edit', [TrackedSkinController::class, 'edit'])->name('skins.edit');
Route::put('/skins/{skin}', [TrackedSkinController::class, 'update'])->name('skins.update');

Route::get('/skins/{skin}/sales', [TrackedSkinController::class, 'sales'])->name('skins.sales');

Route::patch('/skins/{skin}/toggle', [TrackedSkinController::class, 'toggle'])->name('skins.toggle');
Route::patch('/skins/{skin}/favorite', [TrackedSkinController::class, 'favorite'])->name('skins.favorite');
Route::get('/skins/{skin}/note', [TrackedSkinController::class, 'editNote'])->name('skins.note.edit');
Route::put('/skins/{skin}/note', [TrackedSkinController::class, 'updateNote'])->name('skins.note.update');
Route::delete('/skins/{skin}/note', [TrackedSkinController::class, 'destroyNote'])->name('skins.note.destroy');
Route::post('/skins/{skin}/import', ImportSkinSalesController::class)->name('skins.import');
Route::delete('/skins/{skin}', [TrackedSkinController::class, 'destroy'])->name('skins.destroy');

Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');

Route::get('/analytics', AnalyticsController::class)->name('analytics.index');

Route::post('/import-sales', ImportSalesController::class)->name('import-sales');
