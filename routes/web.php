<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConvocatoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConvocatoriaController::class, 'index'])->name('convocatorias.index');
Route::get('/convocatorias/{convocatoria}', [ConvocatoriaController::class, 'show'])->name('convocatorias.show');

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Solo voluntarios autenticados pueden postular
Route::post('/convocatorias/{convocatoria}/postular', [ConvocatoriaController::class, 'postular'])
    ->middleware(['auth', 'rol:voluntario'])
    ->name('convocatorias.postular');

// Solo administrador
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin');
    })->name('admin.panel');
});
