<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Presupuesto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Presupuesto>
 */
class PresupuestoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'categoria_id' => fn (): int => Categoria::query()->firstOrCreate([
                'nombre' => fake()->unique()->word(),
                'tipo' => 'gasto',
            ])->id,
            'mes' => now()->format('Y-m'),
            'limite_mensual' => fake()->randomFloat(2, 100, 100000),
        ];
    }
}
