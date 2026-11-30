@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label>Título</label><br>
    <input type="text" name="titulo" value="{{ old('titulo', $convocatoria->titulo) }}">
</p>
<p>
    <label>Descripción</label><br>
    <textarea name="descripcion" rows="4" cols="40">{{ old('descripcion', $convocatoria->descripcion) }}</textarea>
</p>
<p>
    <label>Ubicación</label><br>
    <input type="text" name="ubicacion" value="{{ old('ubicacion', $convocatoria->ubicacion) }}">
</p>
<p>
    <label>Fecha</label><br>
    <input type="date" name="fecha" value="{{ old('fecha', $convocatoria->fecha ? \Carbon\Carbon::parse($convocatoria->fecha)->format('Y-m-d') : '') }}">
</p>
