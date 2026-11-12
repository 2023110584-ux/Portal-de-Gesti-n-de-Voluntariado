<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use Illuminate\Database\Seeder;

class ConvocatoriaSeeder extends Seeder
{
    public function run(): void
    {
        Convocatoria::create([
            'titulo' => 'Limpieza de playa',
            'descripcion' => 'Jornada de limpieza y reciclaje de residuos.',
            'ubicacion' => 'Costa Verde, Lima',
            'fecha' => '2026-11-22',
        ]);

        Convocatoria::create([
            'titulo' => 'Reforestación',
            'descripcion' => 'Siembra de plantones en zona de ladera.',
            'ubicacion' => 'Huánuco',
            'fecha' => '2026-11-29',
        ]);

        Convocatoria::create([
            'titulo' => 'Apoyo escolar',
            'descripcion' => 'Reforzamiento de matemática y comunicación para niños.',
            'ubicacion' => 'Colegio San Juan',
            'fecha' => '2026-12-03',
        ]);

        Convocatoria::create([
            'titulo' => 'Banco de alimentos',
            'descripcion' => 'Clasificación y entrega de alimentos.',
            'ubicacion' => 'Local municipal',
            'fecha' => '2026-12-10',
        ]);
    }
}