<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SerieController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/series', [SerieController::class, 'all'])->name('series');
Route::get('/series/{slug}', [SerieController::class, 'show'])->name('series-show');