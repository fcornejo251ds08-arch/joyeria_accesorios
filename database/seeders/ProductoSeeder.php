<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::pluck('id');

        foreach (range(1, 20) as $i) {
            Producto::factory()->create([
                'categoria_id' => $categorias->random(),
            ]);
        }
    }
}