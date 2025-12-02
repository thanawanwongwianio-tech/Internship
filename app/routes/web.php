<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/calendar', function () {
    return view('pages.calendar');
})->name('calendar');
