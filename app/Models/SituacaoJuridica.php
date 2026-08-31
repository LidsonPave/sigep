<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'descricao'])]
class SituacaoJuridica extends Model
{
    use HasFactory;

    protected $table = 'situacoes_juridicas';

    public function reclusos(): HasMany
    {
        return $this->hasMany(Recluso::class, 'situacao_juridica_id');
    }

    public function processosJudiciais(): HasMany
    {
        return $this->hasMany(ProcessoJudicial::class, 'situacao_juridica_id');
    }

    public function historicosComoSituacaoAnterior(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'situacao_anterior_id');
    }

    public function historicosComoSituacaoNova(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'situacao_nova_id');
    }
}
