<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class PresupuestosMetasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario = User::query()->where('email', 'demo@finanzapp.test')->first();

        if ($usuario === null) {
            throw new RuntimeException('Ejecuta DemoFinanzasSeeder antes de PresupuestosMetasSeeder.');
        }

        $categoriaAlimentos = Categoria::query()
            ->where('nombre', 'Alimentos')
            ->where('tipo', 'gasto')
            ->firstOrFail();

        $usuario->presupuestos()->firstOrCreate(
            [
                'categoria_id' => $categoriaAlimentos->id,
                'mes' => now()->format('Y-m'),
            ],
            ['limite_mensual' => 4000]
        );

        $meta = $usuario->metas()->firstOrCreate(
            ['nombre' => 'Fondo de emergencia'],
            [
                'monto_objetivo' => 20000,
                'fecha_limite' => now()->addYear()->toDateString(),
            ]
        );

        if (! $meta->abonos()->exists()) {
            $meta->abonos()->create([
                'monto' => 1500,
                'fecha_hora' => now()->startOfDay(),
            ]);
        }
    }
}
