<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar convocatorias</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Gestionar convocatorias</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('admin.convocatorias.create') }}">Nueva convocatoria</a></p>

    @if ($convocatorias->isEmpty())
        <p>No hay convocatorias registradas.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Ubicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($convocatorias as $c)
                    <tr>
                        <td>{{ $c->titulo }}</td>
                        <td>{{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }}</td>
                        <td>{{ $c->ubicacion }}</td>
                        <td>
                            <a href="{{ route('admin.convocatorias.edit', $c) }}">Editar</a>
                            <form method="POST" action="{{ route('admin.convocatorias.destroy', $c) }}" style="display:inline" onsubmit="return confirm('¿Eliminar esta convocatoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
