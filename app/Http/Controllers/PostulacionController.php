<?php

namespace App\Http\Controllers;

class PostulacionController extends Controller
{
    /**
     * Muestra las postulaciones del voluntario con sesión iniciada.
     */
    public function mias()
    {
        $postulaciones = auth()->user()
            ->postulaciones()
            ->with('convocatoria')
            ->latest()
            ->get();

        return view('postulaciones.mias', compact('postulaciones'));
    }
}