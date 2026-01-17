<?php

use App\Events\UserRegisterEvent;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

Route::get('/', function () {
	return view('user.create');
})->name('user.create');


Route::post('/user', function (RegisterRequest $request) {
	$validated = $request->validated();

	$user = User::create($validated);

	UserRegisterEvent::dispatch($user);

	return back()->with('success', 'User Created');

	dd($validated);
})->name('user.store')->middleware('throttle:3,1');
