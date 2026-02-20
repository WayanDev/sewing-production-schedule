<?php

use App\Http\Controllers\LineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/schedules'); 

Route::resource('lines', LineController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('orders', OrderController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('schedules', ScheduleController::class)->only(['index', 'create', 'store', 'show']);

Route::prefix('schedules/{schedule}')
    ->name('schedules.')
    ->group(function () {
        Route::get('days', [ScheduleController::class, 'days'])->name('days');
        Route::post('actual', [ScheduleController::class, 'recordActual'])->name('recordActual');
    });