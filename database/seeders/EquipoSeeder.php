<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Equipo;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Equipo::truncate();
        Schema::enableForeignKeyConstraints();

        $equipos = [
            ['nombre' => 'Alianza Lima',        'ciudad' => 'Lima',        'fundacion' => 1901, 'precio_membresia' => 120.00, 'id_deporte' => 1, 'escudo' => 'alianza.jpg'],
            ['nombre' => 'Universitario',       'ciudad' => 'Lima',        'fundacion' => 1924, 'precio_membresia' => 115.00, 'id_deporte' => 1, 'escudo' => 'universitario.jpg'],
            ['nombre' => 'Sporting Cristal',    'ciudad' => 'Lima',        'fundacion' => 1955, 'precio_membresia' => 110.00, 'id_deporte' => 1, 'escudo' => 'cristal.jpg'],
            ['nombre' => 'Cienciano',           'ciudad' => 'Cusco',       'fundacion' => 1901, 'precio_membresia' =>  95.00, 'id_deporte' => 1, 'escudo' => null],
            ['nombre' => 'Melgar',              'ciudad' => 'Arequipa',    'fundacion' => 1915, 'precio_membresia' => 100.00, 'id_deporte' => 1, 'escudo' => 'melgar.jpg'],
            ['nombre' => 'Leones del Básquet',  'ciudad' => 'Lima',        'fundacion' => 1998, 'precio_membresia' =>  80.00, 'id_deporte' => 2, 'escudo' => null],
            ['nombre' => 'Cóndores Volley',     'ciudad' => 'Arequipa',    'fundacion' => 2005, 'precio_membresia' =>  70.00, 'id_deporte' => 3, 'escudo' => null],
            ['nombre' => 'Club Acuático Lima',  'ciudad' => 'Lima',        'fundacion' => 1980, 'precio_membresia' =>  90.00, 'id_deporte' => 4, 'escudo' => null],
        ];

        foreach ($equipos as $eq) {
            Equipo::create($eq);
        }

        $this->command->info('✔ Equipos insertados: ' . count($equipos));
    }
}
