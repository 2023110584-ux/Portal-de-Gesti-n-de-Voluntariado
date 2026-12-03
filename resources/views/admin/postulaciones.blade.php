<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Postulaciones</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Postulaciones recibidas</h1>

        <p>
            <a class="boton" href="{{ route('admin.panel') }}">
                Volver al panel
            </a>
        </p>

        @if ($postulaciones->isEmpty())
            <p>Todavía no hay postulaciones.</p>
        @else
            <table class="tabla">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Convocatoria</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Motivo</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($postulaciones as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->convocatoria->titulo ?? $p->convocatoria->nombre ?? '-' }}</td>
                            <td>{{ $p->nombre }}</td>
                            <td>{{ $p->correo }}</td>
                            <td>{{ $p->motivo }}</td>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>