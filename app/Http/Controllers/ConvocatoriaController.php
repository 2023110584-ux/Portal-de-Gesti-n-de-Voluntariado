<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use Illuminate\Http\Request;
use Carbon\Carbon;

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
     * Valida y guarda una postulación.
     */
    public function postular(Request $request, Convocatoria $convocatoria)
    {
        if (Carbon::parse($convocatoria->fecha)->startOfDay()->lt(Carbon::today())) {
            return redirect()
                ->route('convocatorias.show', $convocatoria)
                ->with('error', 'Esta convocatoria ya ha vencido.');
        }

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