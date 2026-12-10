<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Vendedor;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $clientes  = Cliente::pluck('id');
        $productos = Producto::all();
        $turnos    = ['09:30', '10:30', '11:30', '15:00', '16:30', '18:00'];

        foreach (Vendedor::where('activo', true)->get() as $vendedor) {
            foreach (range(-3, 2) as $dia) {
                $fecha = today()->addDays($dia);
                if ($fecha->isWeekend()) {
                    continue;
                }
                foreach ($turnos as $hora) {
                    if (fake()->boolean(45)) {
                        continue;
                    }
                    $momento  = $fecha->copy()->setTimeFromTimeString($hora);
                    $producto = $productos->random();
                    $cantidad = fake()->numberBetween(1, 2);

                    Venta::create([
                        'numero_boleta' => 'B001-' . fake()->unique()->numerify('######'),
                        'cliente_id'    => $clientes->random(),
                        'vendedor_id'   => $vendedor->id,
                        'producto_id'   => $producto->id,
                        'cantidad'      => $cantidad,
                        'total'         => round($producto->precio * $cantidad, 2),
                        'fecha_venta'   => $momento,
                        'estado'        => $momento->isPast()
                            ? (fake()->boolean(90) ? 'pagada' : 'anulada')
                            : 'pendiente',
                    ]);
                }
            }
        }
    }
}