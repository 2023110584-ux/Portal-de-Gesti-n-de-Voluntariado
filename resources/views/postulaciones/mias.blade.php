<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis postulaciones</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Mis postulaciones</h1>

        @if ($postulaciones->isEmpty())
            <p>Todavía no has enviado postulaciones.</p>
        @else
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Convocatoria</th>
                        <th>Fecha de la convocatoria</th>
                        <th>Motivo</th>
                        <th>Enviada el</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($postulaciones as $p)
                        <tr>
                            <td>{{ $p->convocatoria->titulo }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->convocatoria->fecha)->format('d/m/Y') }}</td>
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