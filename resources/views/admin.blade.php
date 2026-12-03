<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administrador</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Panel de administrador</h1>

        <p>Bienvenido, {{ auth()->user()->name }}.</p>

        <hr>

        <h2>Opciones de administración</h2>

        <ul>
            <li>
                <a class="boton" href="{{ route('admin.convocatorias.index') }}">
                    Gestionar convocatorias
                </a>
            </li>
            <li>
                <a class="boton" href="{{ route('admin.postulaciones') }}">
                    Ver postulaciones
                </a>
            </li>
        </ul>
    </main>
</body>
</html>