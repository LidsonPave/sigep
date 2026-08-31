<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'recluso_id',
    'user_id',
    'tipo',
    'descricao',
    'origem',
    'destino',
    'data_movimentacao',
    'observacoes',
])]
class Movimentacao extends Model
{
    use HasFactory;

    protected $table = 'movimentacoes';

    protected function casts(): array
    {
        return [
            'data_movimentacao' => 'datetime',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
