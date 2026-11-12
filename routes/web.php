<?php

use App\Http\Controllers\ConvocatoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConvocatoriaController::class, 'index'])->name('convocatorias.index');
Route::get('/convocatorias/{convocatoria}', [ConvocatoriaController::class, 'show'])->name('convocatorias.show');
Route::post('/convocatorias/{convocatoria}/postular', [ConvocatoriaController::class, 'postular'])->name('convocatorias.postular');