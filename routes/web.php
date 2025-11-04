<?php

declare(strict_types=1);

use App\Http\Controllers\UrlShortenerController;
use Illuminate\Support\Facades\Route;


Route::get('/shorten', [UrlShortenerController::class, 'shorten']);
Route::get('/{hash}', [UrlShortenerController::class, 'redirect'])
    ->where('hash', '[a-zA-Z0-9]{8}');
