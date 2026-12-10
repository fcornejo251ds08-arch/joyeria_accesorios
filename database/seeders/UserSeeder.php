<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador Joyería', 'email' => 'admin@joyeria.test',     'rol' => 'administrador'],
            ['name' => 'Valeria Huamán',        'email' => 'vendedor@joyeria.test',  'rol' => 'vendedor'],
            ['name' => 'Carlos Almacén',        'email' => 'almacen@joyeria.test',   'rol' => 'almacenero'],
        ];

        foreach ($usuarios as $u) {
            User::create([
                'name'     => $u['name'],
                'email'    => $u['email'],
                'password' => 'password',
                'rol'      => $u['rol'],
            ]);
        }
    }
}