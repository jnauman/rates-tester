<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TuitionRateController;
use App\Http\Controllers\RolloverController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/rates/edit', [TuitionRateController::class, 'edit'])->name('rates.edit');
Route::post('/rates/update', [TuitionRateController::class, 'update'])->name('rates.update');

Route::get('/rollover', [RolloverController::class, 'create'])->name('rollover.create');
Route::post('/rollover', [RolloverController::class, 'store'])->name('rollover.store');
