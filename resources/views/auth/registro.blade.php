<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Crear cuenta</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('registro.post') }}">
        @csrf
        <p>
            <label>Nombre</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </p>
        <p>
            <label>Correo</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>
            <label>Contraseña</label><br>
            <input type="password" name="password">
        </p>
        <p>
            <label>Confirmar contraseña</label><br>
            <input type="password" name="password_confirmation">
        </p>
        <button type="submit">Registrarme</button>
    </form>

    <p><a href="{{ route('login') }}">Ya tengo cuenta</a></p>
</body>
</html>
