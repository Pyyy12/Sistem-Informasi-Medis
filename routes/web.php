<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicalRecordController;

Route::get('/', function () {
    return redirect()->route('medical-records.index');
});

Route::resource('medical-records', MedicalRecordController::class)->only([
    'index', 'create', 'store', 'show'
]);