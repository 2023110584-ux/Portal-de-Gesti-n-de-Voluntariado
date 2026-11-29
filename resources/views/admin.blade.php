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
    <p><a href="{{ route('admin.postulaciones') }}">Ver postulaciones</a></p>
    <p><a href="{{ route('convocatorias.index') }}">Ver convocatorias</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>