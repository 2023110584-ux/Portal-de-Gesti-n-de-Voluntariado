<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Voluntariado</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <section class="bienvenida">
            <h1>Portal de Gestión de Voluntariado</h1>
            <p>Encuentra convocatorias y súmate como voluntario.</p>
        </section>

        <h2>Convocatorias disponibles</h2>

        <div class="convocatorias">
            @forelse ($convocatorias as $convocatoria)
                <div class="tarjeta">
                    <h3>{{ $convocatoria->titulo }}</h3>

                    <p><strong>Fecha:</strong>
                        {{ \Carbon\Carbon::parse($convocatoria->fecha)->format('d/m/Y') }}
                    </p>

                    <p><strong>Ubicación:</strong> {{ $convocatoria->ubicacion }}</p>

                    <p>{{ $convocatoria->descripcion }}</p>

                    <a class="boton" href="{{ route('convocatorias.show', $convocatoria) }}">
                        Ver detalle y postular
                    </a>
                </div>
            @empty
                <p>No hay convocatorias registradas por el momento.</p>
            @endforelse
        </div>
    </main>
</body>
</html>