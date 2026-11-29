<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
    @include('layouts.menu')
    <h1>Iniciar sesión</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <p>
            <label>Correo</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>
            <label>Contraseña</label><br>
            <input type="password" name="password">
        </p>
        <button type="submit">Entrar</button>
    </form>

    <p><a href="{{ route('registro') }}">Crear cuenta</a></p>
</body>
</html>
