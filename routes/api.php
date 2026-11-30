<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/portfolio', PortfolioController::class);
Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');

Route::get('/contact/token', [ContactController::class, 'token']);
Route::post('/contact', [ContactController::class, 'store'])
    // Size first: checking a header is cheaper than a rate limiter round trip.
    ->middleware(['body.limit:32', 'throttle:contact']);
