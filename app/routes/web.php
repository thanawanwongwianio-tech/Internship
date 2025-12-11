<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LocationController;

Route::get('/', function () {
    return view('pages.Homepage.home');
})->name('home');

Route::get('/calendar', function () {
    return view('pages.Homepage.calendar');
})->name('calendar');

Route::get('/login', function () {
    return view('pages.Auth.login');
})->name('login');

Route::get('/detailcourse', function () {
    return view('pages.Homepage.detailcourse');
})->name('detailcourse');

Route::get('/register', function () {
    return view('pages.Auth.register');
})->name('register');

Route::get('/statusenrollment', function () {
    return view('pages.statusenrollment');
})->name('statusenrollment');

Route::prefix('course')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('course.index');
    Route::get('/create', [CourseController::class, 'create'])->name('course.create');
    Route::post('/store', [CourseController::class, 'store'])->name('course.store');
    Route::get('/edit/{id}', [CourseController::class, 'edit'])->name('course.edit');
    Route::put('/update/{id}', [CourseController::class, 'update'])->name('course.update');
    Route::delete('/destroy/{id}', [CourseController::class, 'destroy'])->name('course.destroy');
});

Route::get('/course_session', function () {
    return view('pages.Course_Session.course_session');
})->name('course_session');

Route::get('/course_session/add', function () {
    return view('pages.Course_Session.add');
})->name('add_course_session');

Route::get('/historyenrollment', function () {
    return view('pages.historyenrollment');
})->name('historyenrollment');

Route::prefix('location')->group(function () {
    Route::get('/', [LocationController::class, 'index'])->name('location');
    Route::get('/create', [LocationController::class, 'create'])->name('location.create');
    Route::post('/store', [LocationController::class, 'store'])->name('location.store');
    Route::get('/edit/{id}', [LocationController::class, 'edit'])->name('location.edit');
    Route::put('/update/{id}', [LocationController::class, 'update'])->name('location.update');
    Route::delete('/destroy/{id}', [LocationController::class, 'destroy'])->name('location.destroy');
    Route::post('/toggle/{id}', [LocationController::class, 'toggle'])->name('location.toggle');

});

Route::get('/user_manage', function () {
    return view('pages.User_Management.user_manage');
})->name('user_manage');

Route::get('/user_manage/add', function () {
    return view('pages.User_Management.add_user');
})->name('add_user');


Route::get('/user_manage/add_info', function () {
    return view('pages.User_Management.add_info_user');
})->name('add_info_user');

Route::get('/user_manage/delete_user', function () {
    return view('components.User_Management.delete_user_modal');
})->name('delete_user_modal');
