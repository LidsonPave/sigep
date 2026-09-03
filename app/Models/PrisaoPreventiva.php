<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'processo_id',
    'data_inicio',
    'data_deducao_acusacao',
    'data_notificacao_acusacao',
    'ha_audiencia_preliminar',
    'data_despacho_pronuncia',
    'categoria_especial',
    'excepcional_complexidade',
    'data_declaracao_complexidade',
    'data_sentenca_1a_instancia',
    'pena_fixada_meses',
    'em_recurso',
    'observacoes',
])]
class PrisaoPreventiva extends Model
{
    protected $table = 'prisoes_preventivas';

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_deducao_acusacao' => 'date',
            'data_notificacao_acusacao' => 'date',
            'ha_audiencia_preliminar' => 'boolean',
            'data_despacho_pronuncia' => 'date',
            'excepcional_complexidade' => 'boolean',
            'data_declaracao_complexidade' => 'date',
            'data_sentenca_1a_instancia' => 'date',
            'em_recurso' => 'boolean',
        ];
    }

    public function processo(): BelongsTo
    {
        return $this->belongsTo(ProcessoJudicial::class, 'processo_id');
    }
}
