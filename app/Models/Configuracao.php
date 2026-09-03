<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nome_instituicao',
    'sigla',
    'logotipo',
    'endereco',
    'telefone',
    'email',
    'observacoes',
    'dias_alerta_prisao_preventiva',
])]
class Configuracao extends Model
{
    protected $table = 'configuracoes';

    /**
     * As configuracoes sao um registo unico (linha id=1). Cria-o se ainda nao existir.
     */
    public static function atual(): self
    {
        return static::firstOrCreate(['id' => 1], ['nome_instituicao' => 'SIGEP']);
    }
}
