<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/second', function () {
    return view('second');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');