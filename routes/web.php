<?php

use Illuminate\Support\Facades\Route;

// Redirect ke /welcome saat membuka /
Route::get('/', function () {
    return redirect('/welcome');
});

// Halaman Welcome
Route::get('/welcome', function () {
    return view('welcome');
});

// Halaman Portofolio
Route::get('/portfolio', function () {
    return view('portfolio');
});

// Halaman Hoby
Route::get('/hobby', function () {
    return view('hobby');
});

// Halaman Journey
Route::get('/journey', function () {
    return view('journey');
});
