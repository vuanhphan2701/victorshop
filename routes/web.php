<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('VictorShop');
})->name('home');
