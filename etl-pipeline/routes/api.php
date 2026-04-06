<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Stats\GenderController;
use App\Http\Controllers\Stats\TeacherStatsController;
use App\Http\Controllers\Stats\GraduateStatController;
use App\Http\Controllers\Stats\StudentStatsController;
use App\Http\Controllers\Stats\AdmissionStatsController;
use App\Http\Controllers\Stats\ScholarshipStatsController;
use App\Http\Controllers\Stats\RegistrationStatsController;
use App\Http\Controllers\becas\BecasController;
use App\Http\Controllers\docentes\DocentesController;
use App\Http\Controllers\EtlController;

Route::prefix('v1')->group(function () {
    Route::get('/becas', [BecasController::class, 'index']);
    Route::get('/docentes', [DocentesController::class, 'index']);
    Route::post('/run-etl', [EtlController::class, 'loadDataset'])->name('etl.run');
    Route::get('/run-etl/{requestId}', [EtlController::class, 'showStatus'])->name('etl.status');
    Route::get('/etl/history', [EtlController::class, 'showHistory'])->name('etl.history');


    Route::prefix('stats')->group(function () {
        Route::get('/gender', [GenderController::class, 'index']);

        Route::prefix('admissions')->group(function () {
            Route::get('/', [AdmissionStatsController::class, 'index']);
            Route::get('/by-year', [AdmissionStatsController::class, 'admissionsByYear']);
            Route::get('/by-faculty', [AdmissionStatsController::class, 'admissionsByFaculty']);
            Route::get('/by-career', [AdmissionStatsController::class, 'admissionsByCareer']);
            Route::get('/score-average', [AdmissionStatsController::class, 'admissionScoreAverage']);
            Route::get('/score-distribution', [AdmissionStatsController::class, 'admissionScoreDistribution']);
        });

        Route::prefix('students')->group(function () {
            Route::get('/by-gestion', [StudentStatsController::class, 'studentsByGestion']);
            Route::get('/by-faculty', [StudentStatsController::class, 'studentsByFaculty']);
            Route::get('/by-gender', [StudentStatsController::class, 'studentsByGender']);
            Route::get('/by-career', [StudentStatsController::class, 'studentsByYear']);
            Route::get('/year-on-year-growth', [StudentStatsController::class, 'yearOnYearGrowth']);
            Route::get('/age-distribution', [StudentStatsController::class, 'ageDistribution']);
        });

        Route::prefix('graduates')->group(function () {
            Route::get('/', [GraduateStatController::class, 'index']);
            Route::get('/by-year', [GraduateStatController::class, 'graduatesPerYear']);
            Route::get('/modality-title', [GraduateStatController::class, 'modalityTitle']);
        });

        Route::prefix('registrations')->group(function () {
            Route::get('/', [RegistrationStatsController::class, 'index']);
            Route::get('/by-year', [RegistrationStatsController::class, 'registrationsByYear']);
            Route::get('/by-faculty', [RegistrationStatsController::class, 'registrationsByFaculty']);
            Route::get('/by-career', [RegistrationStatsController::class, 'registrationsByCareer']);
            Route::get('/by-enrollment-type', [RegistrationStatsController::class, 'registrationsByEnrollmentType']);
        });

        Route::prefix('scholarships')->group(function () {
            Route::get('/', [ScholarshipStatsController::class, 'index']);
            Route::get('/amount', [ScholarshipStatsController::class, 'scholarshipAmount']);
            Route::get('/percentage', [ScholarshipStatsController::class, 'scholarshipPercentage']);
            Route::get('/type-distribution', [ScholarshipStatsController::class, 'scholarshipTypeDistribution']);
        });

        Route::prefix('teachers')->group(function () {
            Route::get('/', [TeacherStatsController::class, 'index']);
        });
    });
});
