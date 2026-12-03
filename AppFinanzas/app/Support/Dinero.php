<?php

namespace App\Support;

class Dinero
{
    /** Da formato a un monto con la moneda del usuario: $1,234.50 MXN (negativos: -$69.00 MXN) */
    public static function formato(float|int|string|null $monto, ?string $moneda = null): string
    {
        $numero = (float) $monto;
        $signo = $numero < 0 ? '-' : '';

        return $signo . '$' . number_format(abs($numero), 2) . ' ' . ($moneda ?: 'MXN');
    }
}
