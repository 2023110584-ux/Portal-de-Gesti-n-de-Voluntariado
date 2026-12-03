<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar convocatoria</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Editar convocatoria</h1>

        <form class="formulario" method="post" action="{{ route('admin.convocatorias.update', $convocatoria) }}">
            @csrf
            @method('PUT')

            @include('admin.convocatorias._form')

            <button type="submit">Actualizar</button>

            <a class="boton" href="{{ route('admin.convocatorias.index') }}">
                Cancelar
            </a>
        </form>
    </main>
</body>
</html>