<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'user.create')->name('user.create');

Route::post('/user', [UserController::class, 'store'])->name('user.store')->middleware('throttle:3,1');
