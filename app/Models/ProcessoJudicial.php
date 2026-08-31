<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'recluso_id',
    'crime_id',
    'numero_processo',
    'tribunal',
    'data_abertura',
    'situacao_juridica_id',
    'observacoes',
])]
class ProcessoJudicial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'processos_judiciais';

    protected function casts(): array
    {
        return [
            'data_abertura' => 'date',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function crime(): BelongsTo
    {
        return $this->belongsTo(Crime::class);
    }

    public function situacaoJuridica(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class);
    }

    public function historicoSituacoes(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'processo_id');
    }
}
