<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeansController;  // ← ДОБАВИТЕ ЭТУ СТРОКУ!
use App\Http\Controllers\KlientController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/seansy', [SeansController::class, 'index']);  // ← ПРОСТОЙ РОУТ!

Route::get('/klienty', [KlientController::class, 'index']);
