<?php 

use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'welcome'])->name('welcome');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/hobby', [PageController::class, 'hobby'])->name('hobby');
Route::get('/journey', [PageController::class, 'journey'])->name('journey');
