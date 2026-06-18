<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movie/{id}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/booking/{schedule_id}', [MovieController::class, 'booking'])->name('ticket.booking');
Route::post('/booking/{schedule_id}', [MovieController::class, 'checkout'])->name('ticket.checkout');
