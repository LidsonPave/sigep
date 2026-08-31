<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nome_completo',
    'nome_pai',
    'nome_mae',
    'bi',
    'data_nascimento',
    'sexo',
    'nacionalidade',
    'contacto',
    'fotografia',
    'situacao_juridica_id',
    'cela_id',
    'data_entrada',
    'observacoes',
])]
class Recluso extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reclusos';

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'data_entrada' => 'date',
        ];
    }

    public function situacaoJuridica(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class);
    }

    public function cela(): BelongsTo
    {
        return $this->belongsTo(Cela::class);
    }

    public function processosJudiciais(): HasMany
    {
        return $this->hasMany(ProcessoJudicial::class);
    }

    public function historicoSituacoes(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class);
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class);
    }
}
