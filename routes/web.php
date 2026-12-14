<?php

use Illuminate\Support\Facades\Route;

// The Vue SPA handles every non-API path.
Route::view('/{any?}', 'app')->where('any', '^(?!api(/|$)|build/).*$')->name('spa');
