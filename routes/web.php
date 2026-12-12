<?php

use App\Http\Controllers\MapController;
use App\Http\Controllers\QrCheckpointController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapController::class, 'index'])->name('map.index');
Route::get('/api/spots', [MapController::class, 'spots'])->name('map.spots');
Route::get('/api/route', [MapController::class, 'route'])->name('map.route');
Route::get('/api/spots/search', [MapController::class, 'search'])->name('map.search');

Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

Route::get('/qr-checkpoints', [QrCheckpointController::class, 'index'])->name('qr.index');
Route::get('/scan/{code}', [QrCheckpointController::class, 'scan'])->name('qr.scan');
Route::get('/api/qr/resolve', [QrCheckpointController::class, 'resolve'])->name('qr.resolve');
