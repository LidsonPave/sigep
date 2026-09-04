<?php

namespace App\Support;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Ajudante central para registar eventos de auditoria (Decisao C / modulo Auditoria).
 * Um unico ponto de escrita na tabela `logs`, para nao repetir logica em cada Controller.
 */
class Auditoria
{
    public static function registar(string $acao, ?string $tabela = null, ?int $registoId = null, ?string $descricao = null): void
    {
        Log::create([
            'user_id' => Auth::id(),
            'acao' => $acao,
            'tabela_afetada' => $tabela,
            'registro_id' => $registoId,
            'descricao' => $descricao,
            'data_hora' => now(),
            'endereco_ip' => Request::ip(),
        ]);
    }
}
