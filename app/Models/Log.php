<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'acao',
    'tabela_afetada',
    'registro_id',
    'descricao',
    'data_hora',
    'endereco_ip',
])]
class Log extends Model
{
    use HasFactory;

    protected $table = 'logs';

    protected function casts(): array
    {
        return [
            'data_hora' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
