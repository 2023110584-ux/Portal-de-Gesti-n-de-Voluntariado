<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva convocatoria</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Nueva convocatoria</h1>

    <form method="POST" action="{{ route('admin.convocatorias.store') }}">
        @csrf
        @include('admin.convocatorias._form')
        <button type="submit">Guardar</button>
        <a href="{{ route('admin.convocatorias.index') }}">Cancelar</a>
    </form>
</body>
</html>
