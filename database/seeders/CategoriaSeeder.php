<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Anillos',  'descripcion' => 'Anillos de compromiso, aros y sortijas'],
            ['nombre' => 'Collares', 'descripcion' => 'Collares, gargantillas y cadenas finas'],
            ['nombre' => 'Pulseras', 'descripcion' => 'Pulseras, esclavas y brazaletes'],
            ['nombre' => 'Aretes',   'descripcion' => 'Aretes, argollas y topitos'],
            ['nombre' => 'Relojes',  'descripcion' => 'Relojes de vestir y colección'],
        ];

        foreach ($categorias as $c) {
            Categoria::create([
                'nombre'      => $c['nombre'],
                'descripcion' => $c['descripcion'],
                'activo'      => true,
            ]);
        }
    }
}