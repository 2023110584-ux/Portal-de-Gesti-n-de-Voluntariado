<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administrador</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Panel de administrador</h1>
    <p>Bienvenido, {{ auth()->user()->name }}.</p>
    <ul>
        <li><a href="{{ route('admin.convocatorias.index') }}">Gestionar convocatorias</a></li>
        <li><a href="{{ route('admin.postulaciones') }}">Ver postulaciones</a></li>
    </ul>
</body>
</html>
