<?php

use App\Http\Controllers\ValidateFormController;
use Illuminate\Support\Facades\Route;

Route::get('/enroll-status/check', [ValidateFormController::class, 'checkStatus'])->name('api.checkStatus');
Route::post('/update-status-evaluate', [ValidateFormController::class, 'updateEvaluationStatus'])->name('api.update-status');
