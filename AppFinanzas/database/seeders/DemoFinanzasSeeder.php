<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Usuario de demostración con seis meses de movimientos, para ver reportes y
 * estado de cuenta con datos reales.  Correo: demo@finanzapp.test  Contraseña: demo12345
 * Es idempotente: si el usuario ya tiene movimientos, no duplica nada.
 */
class DemoFinanzasSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategoriaSeeder::class);

        $usuario = User::firstOrCreate(
            ['email' => 'demo@finanzapp.test'],
            ['name' => 'Usuario Demo', 'password' => 'demo12345', 'moneda' => 'MXN']
        );

        if ($usuario->transacciones()->exists()) {
            return;
        }

        $cat = fn (string $nombre, string $tipo) => Categoria::where('nombre', $nombre)->where('tipo', $tipo)->value('id');

        // [día del mes, tipo, categoría, descripción, monto base]
        $plantilla = [
            [1,  'ingreso', 'Salario',         'Pago de nómina',                 15000],
            [3,  'gasto',   'Vivienda',        'Renta del departamento',          4500],
            [5,  'gasto',   'Servicios',       'Luz e internet',                   780],
            [6,  'gasto',   'Alimentos',       'Despensa de la semana',            850],
            [9,  'gasto',   'Transporte',      'Recarga de tarjeta de transporte', 400],
            [12, 'ingreso', 'Ventas',          'Trabajo freelance',               2500],
            [13, 'gasto',   'Alimentos',       'Despensa de la semana',            920],
            [16, 'gasto',   'Entretenimiento', 'Cine y cena',                      450],
            [20, 'gasto',   'Alimentos',       'Despensa de la semana',            780],
            [23, 'gasto',   'Salud',           'Farmacia',                         320],
            [26, 'gasto',   'Educación',       'Material y copias',                260],
        ];

        $hoy = now();
        for ($atras = 5; $atras >= 0; $atras--) {
            $mes = $hoy->copy()->startOfMonth()->subMonthsNoOverflow($atras);

            foreach ($plantilla as $i => [$dia, $tipo, $categoria, $descripcion, $monto]) {
                // Variación fija (sin azar) para que la demo siempre se vea igual.
                $variacion = $tipo === 'gasto' ? (($atras * 37 + $i * 53) % 21) - 10 : 0;
                $fecha = $mes->copy()->day(min($dia, $mes->daysInMonth))->setTime(9 + ($i % 9), ($i * 7) % 60);

                if ($fecha->isFuture()) {
                    continue;
                }

                $usuario->transacciones()->create([
                    'categoria_id' => $cat($categoria, $tipo),
                    'tipo'         => $tipo,
                    'monto'        => $monto + $variacion,
                    'fecha_hora'   => $fecha,
                    'descripcion'  => $descripcion,
                ]);
            }
        }
    }
}
