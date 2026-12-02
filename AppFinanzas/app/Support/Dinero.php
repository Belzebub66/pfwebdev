<?php

namespace App\Support;

class Dinero
{
    /** Da formato a un monto con la moneda del usuario: $1,234.50 MXN */
    public static function formato(float|int|string|null $monto, ?string $moneda = null): string
    {
        return '$' . number_format((float) $monto, 2) . ' ' . ($moneda ?: 'MXN');
    }
}
