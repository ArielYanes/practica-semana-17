<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Ficción', 'descripcion' => 'Obras literarias basadas en hechos imaginarios.'],
            ['nombre' => 'No Ficción', 'descripcion' => 'Obras literarias basadas en hechos reales.'],
            ['nombre' => 'Ciencia', 'descripcion' => 'Libros sobre descubrimientos y teorías científicas.'],
            ['nombre' => 'Historia', 'descripcion' => 'Libros que narran y analizan eventos del pasado.'],
            ['nombre' => 'Tecnología', 'descripcion' => 'Libros sobre informática, programación y avances tecnológicos.'],
            ['nombre' => 'Novela', 'descripcion' => 'Obras literarias narrativas de cierta extensión.'],
        ];

        foreach ($categorias as $categoria) {
            \App\Models\Categoria::create($categoria);
        }
    }
}
