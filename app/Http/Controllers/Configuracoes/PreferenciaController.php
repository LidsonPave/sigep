<?php

namespace App\Http\Controllers\Configuracoes;

use App\Http\Controllers\Controller;
use App\Http\Requests\PreferenciaUtilizadorRequest;
use App\Models\PreferenciaUtilizador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PreferenciaController extends Controller
{
    public function update(PreferenciaUtilizadorRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $dados['alertas_visuais'] = $request->boolean('alertas_visuais');
        $dados['som_alertas_criticos'] = $request->boolean('som_alertas_criticos');

        PreferenciaUtilizador::doUtilizador(Auth::user())->update($dados);

        return redirect()->route('configuracoes.index')->with('success_preferencias', 'Preferências atualizadas com sucesso.');
    }
}
