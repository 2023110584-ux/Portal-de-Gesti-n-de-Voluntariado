<?php

namespace Tests\Feature;

use App\Models\Convocatoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoluntariadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_listar_convocatorias(): void
    {
        Convocatoria::create([
            'titulo' => 'Limpieza de parque',
            'descripcion' => 'Actividad de voluntariado',
            'ubicacion' => 'Parque central',
            'fecha' => now()->addDays(7)->toDateString(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Limpieza de parque');
    }

    public function test_postular_convocatoria_vigente(): void
    {
        $convocatoria = Convocatoria::create([
            'titulo' => 'Reforestación',
            'descripcion' => 'Plantación de árboles',
            'ubicacion' => 'Parque central',
            'fecha' => now()->addDays(7)->toDateString(),
        ]);

        $response = $this->post(
            route('convocatorias.postular', $convocatoria),
            [
                'nombre' => 'Voluntario de prueba',
                'correo' => 'prueba@correo.test',
                'motivo' => 'Deseo participar',
            ]
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('postulacions', [
            'convocatoria_id' => $convocatoria->id,
            'correo' => 'prueba@correo.test',
        ]);
    }

    public function test_no_postular_convocatoria_vencida(): void
    {
        $convocatoria = Convocatoria::create([
            'titulo' => 'Limpieza de playa',
            'descripcion' => 'Recojo de residuos',
            'ubicacion' => 'Playa',
            'fecha' => now()->subDays(7)->toDateString(),
        ]);

        $response = $this->post(
            route('convocatorias.postular', $convocatoria),
            [
                'nombre' => 'Voluntario de prueba',
                'correo' => 'prueba@correo.test',
                'motivo' => 'Deseo participar',
            ]
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('postulacions', 0);
    }

    public function test_voluntario_no_accede_al_admin(): void
    {
        $usuario = User::factory()->create([
            'rol' => 'voluntario',
        ]);

        $response = $this->actingAs($usuario)->get('/admin');

        $response->assertStatus(403);
    }
}