<?php

use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapController::class, 'index'])->name('map.index');
Route::get('/api/route', [MapController::class, 'route'])->name('map.route');
Route::get('/api/spots/search', [MapController::class, 'search'])->name('map.search');
