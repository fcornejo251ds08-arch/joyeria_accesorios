<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'      => fake()->unique()->randomElement([
                'Anillos', 'Collares', 'Pulseras', 'Aretes',
                'Relojes', 'Dijes', 'Cadenas', 'Conjuntos',
            ]),
            'descripcion' => fake()->sentence(),
            'activo'      => true,
        ];
    }
}