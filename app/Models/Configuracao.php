<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nome_instituicao',
    'sigla',
    'endereco',
    'telefone',
    'email',
    'notificacoes_ativas',
    'observacoes',
])]
class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected function casts(): array
    {
        return [
            'notificacoes_ativas' => 'boolean',
        ];
    }

    /**
     * As configuracoes sao um registo unico (linha id=1). Cria-o se ainda nao existir.
     */
    public static function atual(): self
    {
        return static::firstOrCreate(['id' => 1], ['nome_instituicao' => 'SIGEP']);
    }
}
