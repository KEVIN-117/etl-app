<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\becas\BecasController;
use App\Http\Controllers\docentes\DocentesController;
use App\Http\Controllers\EtlController;

Route::prefix('v1')->group(function () {
    Route::get('/becas', [BecasController::class, 'index']);
    Route::get('/docentes', [DocentesController::class, 'index']);
    Route::post('/run-etl', [EtlController::class, 'loadDataset']);
});
