<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/calendar', function () {
    return view('pages.calendar');
})->name('calendar');

Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::get('/detailcourse', function () {
    return view('pages.detailcourse');
})->name('detailcourse');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

Route::get('/statusenrollment', function () {
    return view('pages.statusenrollment');
})->name('statusenrollment');

Route::get('/course', function () {
    return view('pages.course');
})->name('course');

Route::get('/course/add', function () {
    return view('pages.course-form');
})->name('add-course');

Route::get('/course_session', function () {
    return view('pages.course_session');
})->name('course_session');
