<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UrlController::class, 'create'])->name('urls.create');
Route::post('/shorten', [UrlController::class, 'store'])->name('urls.store');
Route::get('/{short_code}/stats', [UrlController::class, 'stats'])->name('urls.stats');
Route::get('/{short_code}', [UrlController::class, 'redirect'])->name('urls.redirect');
