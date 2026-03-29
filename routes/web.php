<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

Route::get('/', [ReservationController::class, 'index']);
Route::post('/reserve', [ReservationController::class, 'store']);