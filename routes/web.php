<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/beranda', function () {
    //return 'Hello World'
return view('user.beranda');
});

Route::get('/tentang', function () {
    //return 'Hello World'
return view('user.tentang');
});

Route::get('/kontak', function () {
    //return 'Hello World'
return view('user.kontak');
});

Route::get('/harga', function () {
    //return 'Hello World'
return view('user.harga');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
