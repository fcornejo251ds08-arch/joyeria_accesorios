<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Vendedor;
use Illuminate\Database\Eloquent\Factories\Factory;

class VentaFactory extends Factory
{
    public function definition(): array
    {
        $cantidad = fake()->numberBetween(1, 3);
        $precio   = fake()->randomFloat(2, 60, 900);

        return [
            'numero_boleta' => 'B001-' . fake()->unique()->numerify('######'),
            'cliente_id'    => Cliente::factory(),
            'vendedor_id'   => Vendedor::factory(),
            'producto_id'   => Producto::factory(),
            'cantidad'      => $cantidad,
            'total'         => round($cantidad * $precio, 2),
            'fecha_venta'   => fake()->dateTimeBetween('-5 days', 'now'),
            'estado'        => 'pagada',
        ];
    }
}