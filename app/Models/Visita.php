<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'recluso_id',
    'visitante_id',
    'data_visita',
    'hora_entrada',
    'hora_saida',
    'observacoes',
])]
class Visita extends Model
{
    use HasFactory;

    protected $table = 'visitas';

    protected function casts(): array
    {
        return [
            'data_visita' => 'date',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Visitante::class);
    }
}
