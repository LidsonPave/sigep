<?php

namespace App\Http\Controllers\Configuracoes;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfiguracaoRequest;
use App\Models\Configuracao;
use App\Models\PreferenciaUtilizador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConfiguracaoController extends Controller
{
    public function index(): View
    {
        $podeGerirInstituicao = Gate::allows('gerir-configuracoes');

        $configuracao = $podeGerirInstituicao ? Configuracao::atual() : null;
        $preferencia = PreferenciaUtilizador::doUtilizador(Auth::user());

        return view('configuracoes.index', compact('configuracao', 'preferencia', 'podeGerirInstituicao'));
    }

    public function update(ConfiguracaoRequest $request): RedirectResponse
    {
        Gate::authorize('gerir-configuracoes');

        $dados = $request->validated();
        $dados['notificacoes_ativas'] = $request->boolean('notificacoes_ativas');

        Configuracao::atual()->update($dados);

        return redirect()->route('configuracoes.index')->with('success', 'Configurações atualizadas com sucesso.');
    }
}
