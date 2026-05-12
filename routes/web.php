<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SnackBoxController;

// --- KLANTEN ROUTES ---
Route::get('/', [SnackBoxController::class, 'index']); // De webshop
Route::post('/reserve/{id}', [SnackBoxController::class, 'reserve'])->name('box.reserve');

// --- ADMIN ROUTES ---
Route::get('/admin', [SnackBoxController::class, 'admin'])->name('admin.index'); // Het dashboard
Route::post('/admin/store', [SnackBoxController::class, 'store'])->name('box.store');
Route::delete('/admin/delete/{id}', [SnackBoxController::class, 'destroy'])->name('box.delete');