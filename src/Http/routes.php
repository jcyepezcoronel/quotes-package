<?php

use Illuminate\Support\Facades\Route;
use Jyepez\QuotesPackage\Http\Controllers\QuoteController;

Route::get('/quotes', function () {
return view('quotes::quotes');
});

Route::prefix('api/quotes')->group(function () {
    Route::get('/', [QuoteController::class, 'index']);
    Route::get('/{id}', [QuoteController::class, 'show']);
});