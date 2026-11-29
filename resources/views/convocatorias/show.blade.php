<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $convocatoria->titulo }} - Voluntariado</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    @include('layouts.menu')
    <header class="bg-emerald-700 text-white py-6 shadow">
        <div class="max-w-3xl mx-auto px-4">
            <a href="{{ route('convocatorias.index') }}" class="text-sm text-emerald-100 hover:underline">
                ← Volver a convocatorias
            </a>
            <h1 class="text-3xl font-bold mt-2">{{ $convocatoria->titulo }}</h1>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-8 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-4">
                <span>📅 <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($convocatoria->fecha)->format('d/m/Y') }}</span>
                <span>📍 <strong>Ubicación:</strong> {{ $convocatoria->ubicacion }}</span>
            </div>
            <p class="text-gray-700 leading-relaxed">{{ $convocatoria->descripcion }}</p>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Postular a esta convocatoria</h2>

            <form action="{{ route('convocatorias.postular', $convocatoria) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1" for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-emerald-600">
                    @error('nombre') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required
                           class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-emerald-600">
                    @error('correo') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="motivo">¿Por qué deseas participar?</label>
                    <textarea id="motivo" name="motivo" rows="4" required
                              class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-emerald-600">{{ old('motivo') }}</textarea>
                    @error('motivo') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded transition">
                    Enviar postulación
                </button>
            </form>
        </div>
    </main>
</body>
</html>