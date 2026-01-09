<?php

use App\Http\Controllers\AgeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/hitung-umur');
});

Route::get('/hitung-umur', [AgeController::class, 'index']);
Route::post('/hitung-umur', [AgeController::class, 'hitungUmur']);
