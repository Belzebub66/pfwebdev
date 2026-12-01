<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presupueto extends Model
{
    protected $table = 'presupuestos';

    protected $fillable = [
        'user_id',
        'categoria_id',
        'mes',
        'limite_mensual',
    ];

    protected function casts(): array
    {
        return [
            'mes' => 'date',
            'limite_mensual' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
