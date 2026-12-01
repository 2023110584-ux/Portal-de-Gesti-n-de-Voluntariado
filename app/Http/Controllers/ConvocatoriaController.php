<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    /**
     * Lista las convocatorias ordenadas por fecha.
     */
    public function index()
    {
        $convocatorias = Convocatoria::orderBy('fecha', 'asc')->get();
        return view('convocatorias.index', compact('convocatorias'));
    }

    /**
     * Muestra el detalle de una convocatoria y su formulario de postulación.
     */
    public function show(Convocatoria $convocatoria)
    {
        return view('convocatorias.show', compact('convocatoria'));
    }

    /**
     * Valida y guarda una postulación; si hay sesión, la asocia al usuario.
     */
    public function postular(Request $request, Convocatoria $convocatoria)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'motivo' => 'required|string|max:1000',
        ]);

        $datos['user_id'] = auth()->id();
        $convocatoria->postulaciones()->create($datos);

        return redirect()
            ->route('convocatorias.show', $convocatoria)
            ->with('success', '¡Tu postulación fue enviada con éxito!');
    }
}
