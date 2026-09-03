<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'recluso_id',
    'crime_id',
    'crime_outro',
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

    public function prisaoPreventiva(): HasOne
    {
        return $this->hasOne(PrisaoPreventiva::class, 'processo_id');
    }

    /**
     * Texto do crime/acusacao a exibir, seja do catalogo ou "Outro".
     */
    public function getCrimeDescricaoAttribute(): ?string
    {
        return $this->crime_id ? $this->crime?->nome : $this->crime_outro;
    }

    /**
     * Matriz de transicoes permitidas de situacao juridica (Decisao F).
     * Chave: situacao atual (nome). Valor: array de situacoes destino permitidas (nomes).
     */
    public static function transicoesPermitidas(): array
    {
        return [
            'Preventivo' => ['Condenado', 'Libertado'],
            'Condenado' => ['Libertado'],
            'Libertado' => [],
        ];
    }

    /**
     * Rotulo contextual do campo, conforme a situacao juridica do recluso (Decisao E).
     */
    public function getRotuloCrimeAttribute(): string
    {
        return $this->situacaoJuridica?->nome === 'Condenado'
            ? 'Crime pelo qual foi Condenado'
            : 'Acusação / Crime Imputado';
    }
}
