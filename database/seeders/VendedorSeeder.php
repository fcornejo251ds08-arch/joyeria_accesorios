<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendedor;
use Illuminate\Database\Seeder;

class VendedorSeeder extends Seeder
{
    public function run(): void
    {
        $usuarioVendedor = User::where('email', 'vendedor@joyeria.test')->first();

        Vendedor::create([
            'user_id'         => $usuarioVendedor->id,
            'dni'             => '41234567',
            'nombres'         => 'Valeria',
            'apellidos'       => 'Huamán Quispe',
            'turno'           => 'Mañana',
            'codigo_empleado' => 'VND-0001',
            'activo'          => true,
        ]);

        Vendedor::factory()->count(4)->create();
        Vendedor::factory()->inactivo()->create();
    }
}