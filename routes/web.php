<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypingSpeedController;
use App\Http\Controllers\MemoryCardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/typing-speed', [TypingSpeedController::class, 'index'])->name('typing-speed');
Route::get('/memory-card', [MemoryCardController::class, 'index'])->name('memory-card');
