<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VendedorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni'             => fake()->unique()->numerify('########'),
            'nombres'         => fake()->firstName(),
            'apellidos'       => fake()->lastName() . ' ' . fake()->lastName(),
            'turno'           => fake()->randomElement(['Mañana', 'Tarde', 'Completo']),
            'codigo_empleado' => 'VND-' . fake()->unique()->numerify('####'),
            'activo'          => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(fn () => ['activo' => false]);
    }
}