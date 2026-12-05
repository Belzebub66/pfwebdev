<?php

namespace Database\Factories;

use App\Models\AbonoMeta;
use App\Models\Meta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AbonoMeta>
 */
class AbonoMetaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'meta_id' => Meta::factory(),
            'monto' => fake()->randomFloat(2, 1, 10000),
            'fecha_hora' => now(),
        ];
    }
}
