<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeansController;
use App\Http\Controllers\KlientController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/seansy', [SeansController::class, 'index'])->name('seansy.index');
Route::get('/seansy/create', [SeansController::class, 'create'])->name('seansy.create');
Route::post('/seansy', [SeansController::class, 'store'])->name('seansy.store');
Route::get('/seansy/{id}/edit', [SeansController::class, 'edit'])->name('seansy.edit');
Route::put('/seansy/{seans}', [SeansController::class, 'update'])->name('seansy.update');
Route::delete('/seansy/{seans}', [SeansController::class, 'destroy'])->name('seansy.destroy');
Route::resource('seansy', SeansController::class);
