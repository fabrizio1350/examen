<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Deporte;

class DeporteSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Deporte::truncate();
        Schema::enableForeignKeyConstraints();

        $deportes = [
            ['nombre' => 'Fútbol',      'descripcion' => 'Deporte de equipo más popular del mundo, jugado con un balón redondo.'],
            ['nombre' => 'Baloncesto',  'descripcion' => 'Deporte de cancha donde se encesta un balón en un aro elevado.'],
            ['nombre' => 'Voleibol',    'descripcion' => 'Deporte de red donde dos equipos golpean un balón por encima de una malla.'],
            ['nombre' => 'Natación',    'descripcion' => 'Deporte acuático individual o por relevos en piscina olímpica.'],
            ['nombre' => 'Atletismo',   'descripcion' => 'Conjunto de disciplinas físicas como carreras, saltos y lanzamientos.'],
        ];

        foreach ($deportes as $dep) {
            Deporte::create($dep);
        }

        $this->command->info('✔ Deportes insertados: ' . count($deportes));
    }
}
