<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $convocatoria->titulo }} - Voluntariado</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @include('layouts.menu')

    <main class="contenedor">
        <a class="boton" href="{{ route('convocatorias.index') }}">
            Volver a convocatorias
        </a>

        <h1>{{ $convocatoria->titulo }}</h1>

        <p><strong>Fecha:</strong>
            {{ \Carbon\Carbon::parse($convocatoria->fecha)->format('d/m/Y') }}
        </p>

        <p><strong>Ubicación:</strong> {{ $convocatoria->ubicacion }}</p>

        <p>{{ $convocatoria->descripcion }}</p>

        <hr>

        @if (session('success'))
            <p class="mensaje">{{ session('success') }}</p>
        @endif

        @if (\Carbon\Carbon::parse($convocatoria->fecha)->startOfDay()->lt(\Carbon\Carbon::today()))
            <p class="error">Esta convocatoria ya ha vencido. No se aceptan más postulaciones.</p>
        @else

            @if (session('error'))
                <p class="error">{{ session('error') }}</p>
            @endif

            <h2>Postular a esta convocatoria</h2>

            <form class="formulario" action="{{ route('convocatorias.postular', $convocatoria) }}" method="post">
                @csrf

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
                @error('correo')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="motivo">¿Por qué deseas participar?</label>
                <textarea id="motivo" name="motivo" rows="4" required>{{ old('motivo') }}</textarea>
                @error('motivo')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button type="submit">Enviar postulación</button>
            </form>
        @endif
    </main>
</body>
</html>