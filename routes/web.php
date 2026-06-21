<?php

use App\Http\Controllers\PortalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/records/create', [PortalController::class, 'create'])->name('portal.create');
Route::post('/records', [PortalController::class, 'store'])->name('portal.store');
Route::get('/records/{record}', [PortalController::class, 'show'])->name('portal.show');
Route::patch('/records/{record}/status', [PortalController::class, 'updateStatus'])->name('portal.status');
