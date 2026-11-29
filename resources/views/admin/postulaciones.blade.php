<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Postulaciones</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Postulaciones recibidas</h1>
    <p><a href="{{ route('admin.panel') }}">Volver al panel</a></p>

    @if ($postulaciones->isEmpty())
        <p>Todavía no hay postulaciones.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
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
</body>
</html>