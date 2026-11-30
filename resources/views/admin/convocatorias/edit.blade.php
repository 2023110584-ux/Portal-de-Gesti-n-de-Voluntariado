<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar convocatoria</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Editar convocatoria</h1>

    <form method="POST" action="{{ route('admin.convocatorias.update', $convocatoria) }}">
        @csrf
        @method('PUT')
        @include('admin.convocatorias._form')
        <button type="submit">Actualizar</button>
        <a href="{{ route('admin.convocatorias.index') }}">Cancelar</a>
    </form>
</body>
</html>
