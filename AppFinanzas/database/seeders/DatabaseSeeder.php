<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías predeterminadas + usuario de demostración con movimientos.
        $this->call([
            DemoFinanzasSeeder::class,
            PresupuestosMetasSeeder::class,
        ]);
    }
}
