<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;

class AdminPostulacionController extends Controller
{
    /**
     * Lista todas las postulaciones con su convocatoria.
     */
    public function index()
    {
        $postulaciones = Postulacion::with('convocatoria')->latest()->get();

        return view('admin.postulaciones', compact('postulaciones'));
    }
}