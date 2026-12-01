<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'user_id',
        'nombre',
        'tipo',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transacciones(): HasMany
    {
        return $this->hasMany(Transaccion::class, 'categoria_id');
    }

    public function presupuestos(): HasMany
    {
        return $this->hasMany(Presupueto::class, 'categoria_id');
    }
}
