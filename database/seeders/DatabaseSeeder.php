<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategoriaSeeder::class,
            VendedorSeeder::class,
            ClienteSeeder::class,
            ProductoSeeder::class,
            VentaSeeder::class,
            ReservaSeeder::class,
        ]);
    }
}