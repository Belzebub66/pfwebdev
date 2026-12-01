<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meta extends Model
{
    protected $fillable = [
        'user_id',
        'nombre',
        'monto_objetivo',
        'fecha_limite',
    ];

    protected function casts(): array
    {
        return [
            'monto_objetivo' => 'decimal:2',
            'fecha_limite' => 'date',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function abonos(): HasMany
    {
        return $this->hasMany(AbonoMeta::class, 'meta_id');
    }
}
