<?php

use Illuminate\Support\Facades\Route;

// Redirect dari "/" ke "/welcome"
Route::redirect('/', '/welcome');

// Halaman
Route::view('/welcome', 'welcome')->name('welcome');
Route::view('/portfolio', 'portfolio')->name('portfolio');
Route::view('/hobby', 'hobby')->name('hobby');
Route::view('/journey', 'journey')->name('journey');
