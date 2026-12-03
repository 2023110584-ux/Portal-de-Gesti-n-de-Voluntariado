<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar convocatorias</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Gestionar convocatorias</h1>

        @if (session('success'))
            <p class="mensaje">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <p>
            <a class="boton" href="{{ route('admin.convocatorias.create') }}">
                Nueva convocatoria
            </a>
        </p>

        @if ($convocatorias->isEmpty())
            <p>No hay convocatorias registradas.</p>
        @else
            <table class="tabla">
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
                                <a class="boton" href="{{ route('admin.convocatorias.edit', $c) }}">Editar</a>

                                <form method="post" action="{{ route('admin.convocatorias.destroy', $c) }}" style="display: inline;" onsubmit="return confirm('¿Eliminar esta convocatoria?')">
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
    </main>
</body>
</html>