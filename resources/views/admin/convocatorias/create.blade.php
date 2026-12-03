<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva convocatoria</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <h1>Nueva convocatoria</h1>

        <form class="formulario" method="post" action="{{ route('admin.convocatorias.store') }}">
            @csrf

            @include('admin.convocatorias._form')

            <button type="submit">Guardar</button>

            <a class="boton" href="{{ route('admin.convocatorias.index') }}">
                Cancelar
            </a>
        </form>
    </main>
</body>
</html>