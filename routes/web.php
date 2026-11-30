<?php

use App\Http\Controllers\AdminConvocatoriaController;
use App\Http\Controllers\AdminPostulacionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConvocatoriaController;
use App\Http\Controllers\PostulacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConvocatoriaController::class, 'index'])->name('convocatorias.index');
Route::get('/convocatorias/{convocatoria}', [ConvocatoriaController::class, 'show'])->name('convocatorias.show');
Route::post('/convocatorias/{convocatoria}/postular', [ConvocatoriaController::class, 'postular'])->name('convocatorias.postular');

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Solo voluntarios
Route::middleware(['auth', 'rol:voluntario'])->group(function () {
    Route::get('/mis-postulaciones', [PostulacionController::class, 'mias'])->name('postulaciones.mias');
});

// Solo administrador
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin');
    })->name('admin.panel');

    Route::get('/admin/postulaciones', [AdminPostulacionController::class, 'index'])->name('admin.postulaciones');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('convocatorias', AdminConvocatoriaController::class)->except(['show']);
    });
});
