<?php

use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('patients');
});


Route::get('/patients', [PatientController::class, 'showPatients'])->name('patients.show');
Route::post('/patients', [PatientController::class, 'storePatients'])->name('patients.store');
Route::get('/patients', [PatientController::class, 'updatePatients'])->name('patients.update');
Route::get('/patients', [PatientController::class, 'deletePatients'])->name('patients.delete');