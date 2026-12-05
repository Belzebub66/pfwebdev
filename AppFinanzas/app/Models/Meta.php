<?php

namespace App\Models;

use Database\Factories\MetaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nombre', 'monto_objetivo', 'fecha_limite'])]
class Meta extends Model
{
    /** @use HasFactory<MetaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'monto_objetivo' => 'decimal:2',
            'fecha_limite' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function abonos(): HasMany
    {
        return $this->hasMany(AbonoMeta::class);
    }
}
