<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use Illuminate\Http\Request;

class AdminConvocatoriaController extends Controller
{
    /**
     * Lista todas las convocatorias para el administrador.
     */
    public function index()
    {
        $convocatorias = Convocatoria::orderBy('fecha', 'asc')->get();

        return view('admin.convocatorias.index', compact('convocatorias'));
    }

    /**
     * Muestra el formulario para crear una convocatoria.
     */
    public function create()
    {
        return view('admin.convocatorias.create', ['convocatoria' => new Convocatoria()]);
    }

    /**
     * Valida y guarda una convocatoria nueva.
     */
    public function store(Request $request)
    {
        Convocatoria::create($this->validar($request, true));

        return redirect()
            ->route('admin.convocatorias.index')
            ->with('success', 'Convocatoria creada correctamente.');
    }

    /**
     * Muestra el formulario para editar una convocatoria.
     */
    public function edit(Convocatoria $convocatoria)
    {
        return view('admin.convocatorias.edit', compact('convocatoria'));
    }

    /**
     * Valida y actualiza una convocatoria existente.
     */
    public function update(Request $request, Convocatoria $convocatoria)
    {
        $convocatoria->update($this->validar($request, false));

        return redirect()
            ->route('admin.convocatorias.index')
            ->with('success', 'Convocatoria actualizada correctamente.');
    }

    /**
     * Elimina una convocatoria si no tiene postulaciones asociadas.
     */
    public function destroy(Convocatoria $convocatoria)
    {
        if ($convocatoria->postulaciones()->exists()) {
            return back()->with('error', 'No se puede eliminar: la convocatoria tiene postulaciones.');
        }

        $convocatoria->delete();

        return redirect()
            ->route('admin.convocatorias.index')
            ->with('success', 'Convocatoria eliminada correctamente.');
    }

    /**
     * Reglas de validación compartidas. Una convocatoria nueva no admite fechas pasadas.
     */
    private function validar(Request $request, bool $esNueva): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:2000'],
            'ubicacion' => ['required', 'string', 'max:255'],
            'fecha' => $esNueva ? ['required', 'date', 'after_or_equal:today'] : ['required', 'date'],
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'ubicacion.required' => 'La ubicación es obligatoria.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'Ingresa una fecha válida.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
        ]);
    }
}