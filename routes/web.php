<?php

use App\Http\Controllers\PrediksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrediksiController::class, 'index'])->name('prediksi.index');
Route::post('/prediksi', [PrediksiController::class, 'proses'])->name('prediksi.proses');
