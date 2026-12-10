<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'codigo'       => 'JOY-' . fake()->unique()->numerify('#####'),
            'nombre'       => fake()->randomElement([
                'Anillo Solitario', 'Collar Perlas Finas', 'Pulsera Eslabones',
                'Aretes Gota Cristal', 'Reloj Clásico Dorado', 'Dije Corazón',
                'Cadena Veneciana', 'Sortija Compromiso',
            ]) . ' ' . fake()->word(),
            'material'     => fake()->randomElement([
                'Oro 18k', 'Plata 925', 'Oro Rosa 14k', 'Acero Quirúrgico', 'Baño de Oro',
            ]),
            'precio'       => fake()->randomFloat(2, 45, 1850),
            'stock'        => fake()->numberBetween(2, 35),
            'estado'       => 'disponible',
        ];
    }
}