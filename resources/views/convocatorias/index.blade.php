<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal de Voluntariado</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Portal de Gestión de Voluntariado</h1>
    <p>Encuentra convocatorias activas y súmate como voluntario</p>
    <hr>

    <h2>Convocatorias disponibles</h2>

    @forelse ($convocatorias as $convocatoria)
        <div>
            <h3>{{ $convocatoria->titulo }}</h3>
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($convocatoria->fecha)->format('d/m/Y') }}</p>
            <p><strong>Ubicación:</strong> {{ $convocatoria->ubicacion }}</p>
            <p>{{ $convocatoria->descripcion }}</p>
            <a href="{{ route('convocatorias.show', $convocatoria) }}">Ver detalle y postular</a>
        </div>
        <hr>
    @empty
        <p>No hay convocatorias registradas por el momento.</p>
    @endforelse
</body>
</html>