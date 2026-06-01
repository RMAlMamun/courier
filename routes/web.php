<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
Route::patch('/shipments/{courierPackage}/status', [ShipmentController::class, 'updateStatus'])
    ->name('shipments.update-status');
