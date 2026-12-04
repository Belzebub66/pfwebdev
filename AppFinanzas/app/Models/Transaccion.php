<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['categoria_id', 'tipo', 'monto', 'fecha_hora', 'descripcion'])]
class Transaccion extends Model
{
    public const INGRESO = 'ingreso';
    public const GASTO = 'gasto';
    public const TIPOS = [self::INGRESO, self::GASTO];

    // Eloquent pluralizaría "Transaccion" como "transaccions"; la tabla se llama "transacciones".
    protected $table = 'transacciones';

    protected function casts(): array
    {
        return [
            'monto'      => 'decimal:2',
            'fecha_hora' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}
