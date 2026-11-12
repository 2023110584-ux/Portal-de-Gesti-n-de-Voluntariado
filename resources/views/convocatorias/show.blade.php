<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $convocatoria->titulo }} - Voluntariado</title>
</head>
<body>
    <a href="{{ route('convocatorias.index') }}">← Volver a convocatorias</a>

    <h1>{{ $convocatoria->titulo }}</h1>
    <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($convocatoria->fecha)->format('d/m/Y') }}</p>
    <p><strong>Ubicación:</strong> {{ $convocatoria->ubicacion }}</p>
    <p>{{ $convocatoria->descripcion }}</p>

    <hr>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    <h2>Postular a esta convocatoria</h2>

    <form action="{{ route('convocatorias.postular', $convocatoria) }}" method="POST">
        @csrf

        <p>
            <label for="nombre">Nombre completo:</label><br>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            @error('nombre') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="correo">Correo electrónico:</label><br>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
            @error('correo') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="motivo">¿Por qué deseas participar?</label><br>
            <textarea id="motivo" name="motivo" rows="4" cols="40" required>{{ old('motivo') }}</textarea>
            @error('motivo') <br><small>{{ $message }}</small> @enderror
        </p>

        <button type="submit">Enviar postulación</button>
    </form>
</body>
</html>