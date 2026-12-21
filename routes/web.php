<?php

use Illuminate\Support\Facades\Route;

Route::get('/sessions', [SessionController::class, 'index']);
Route::get('/my-session', [SessionController::class, 'actual']);

Route::inertia('/', 'Welcome')->name('home');
