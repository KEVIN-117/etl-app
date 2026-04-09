<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtlController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('v1')->group(function () {
    Route::post('/run-etl', [EtlController::class, 'loadDataset'])->name('etl.run.web');
    Route::get('/run-etl/{requestId}', [EtlController::class, 'showStatus'])->name('etl.status.web');
});
