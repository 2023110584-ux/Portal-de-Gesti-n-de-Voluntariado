@if ($errors->any())
    <ul class="error">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<label for="titulo">Título</label>
<input type="text" id="titulo" name="titulo" value="{{ old('titulo', $convocatoria->titulo) }}" required>

<label for="descripcion">Descripción</label>
<textarea id="descripcion" name="descripcion" rows="4" required>{{ old('descripcion', $convocatoria->descripcion) }}</textarea>

<label for="ubicacion">Ubicación</label>
<input type="text" id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $convocatoria->ubicacion) }}" required>

<label for="fecha">Fecha</label>
<input type="date" id="fecha" name="fecha" value="{{ old('fecha', $convocatoria->fecha ? \Carbon\Carbon::parse($convocatoria->fecha)->format('Y-m-d') : '') }}" required>