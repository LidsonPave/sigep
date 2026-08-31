<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'recluso_id',
    'processo_id',
    'situacao_anterior_id',
    'situacao_nova_id',
    'data_alteracao',
    'observacoes',
])]
class HistoricoSituacaoJuridica extends Model
{
    use HasFactory;

    protected $table = 'historico_situacoes_juridicas';

    protected function casts(): array
    {
        return [
            'data_alteracao' => 'datetime',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function processo(): BelongsTo
    {
        return $this->belongsTo(ProcessoJudicial::class, 'processo_id');
    }

    public function situacaoAnterior(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class, 'situacao_anterior_id');
    }

    public function situacaoNova(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class, 'situacao_nova_id');
    }
}
