<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Libro;

Libro::create([
    'nombre' => 'Cien años de soledad',
    'autor' => 'Gabriel García Márquez',
    'editorial' => 'Editorial Sudamericana',
    'edicion' => '1ra Edición',
    'fecha_lanzamiento' => '1967-05-30',
    'categoria_id' => 1, // Ficción
    'imagen_portada' => 'portadas/cien_anos_soledad.png',
]);

Libro::create([
    'nombre' => 'Clean Code',
    'autor' => 'Robert C. Martin',
    'editorial' => 'Prentice Hall',
    'edicion' => '1ra Edición',
    'fecha_lanzamiento' => '2008-08-01',
    'categoria_id' => 5, // Tecnología
    'imagen_portada' => 'portadas/clean_code.png',
]);

echo "Books inserted successfully!\n";
