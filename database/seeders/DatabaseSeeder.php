<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@voluntariado.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'rol' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'voluntario@voluntariado.test'],
            [
                'name' => 'Voluntario Demo',
                'password' => Hash::make('password'),
                'rol' => 'voluntario',
            ]
        );

        $this->call(ConvocatoriaSeeder::class);
    }
}