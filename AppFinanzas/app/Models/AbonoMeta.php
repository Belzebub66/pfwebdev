<?php

namespace App\Models;

use Database\Factories\AbonoMetaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['meta_id', 'monto', 'fecha_hora'])]
class AbonoMeta extends Model
{
    protected $table = 'abonos_metas';

    /** @use HasFactory<AbonoMetaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha_hora' => 'datetime',
        ];
    }

    public function meta(): BelongsTo
    {
        return $this->belongsTo(Meta::class);
    }
}
