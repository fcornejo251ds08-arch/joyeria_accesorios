<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\Vendedor;
use Illuminate\Database\Seeder;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::orderBy('id')->get();
        $vendedores = Vendedor::where('activo', true)->orderBy('id')->get();

        if ($clientes->isEmpty() || $vendedores->isEmpty()) {
            return;
        }

        foreach (range(-3, 3) as $dia) {
            $inicio = today()->addDays($dia)->setTime(8 + (($dia + 3) % 4), 0);

            Reserva::create([
                'cliente_id' => $clientes->get($dia + 3)->id,
                'vendedor_id' => $vendedores->get(($dia + 3) % $vendedores->count())->id,
                'fecha_hora' => $inicio,
                'fecha_hora_fin' => $inicio->copy()->addMinutes(Reserva::DURACION_MINUTOS),
                'motivo' => fake()->randomElement([
                    'Diseño de anillo de compromiso',
                    'Ajuste de talla',
                    'Tasación de joya',
                ]),
                'estado' => $inicio->isPast() ? 'atendida' : 'pendiente',
            ]);
        }
    }
}
