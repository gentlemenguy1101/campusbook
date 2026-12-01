<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', function () {
    return view('register');
});
Route::get('/login', function () {
    return view('login');
});


Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
Route::view('/uc03-uc04', 'uc03_uc04_prototype');
