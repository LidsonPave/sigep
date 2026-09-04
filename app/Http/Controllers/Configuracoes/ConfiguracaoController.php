<?php

namespace App\Http\Controllers\Configuracoes;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfiguracaoRequest;
use App\Models\Configuracao;
use App\Models\PreferenciaUtilizador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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
        $configuracao = Configuracao::atual();

        if ($request->hasFile('logotipo')) {
            if ($configuracao->logotipo) {
                Storage::disk('public')->delete($configuracao->logotipo);
            }
            $dados['logotipo'] = $request->file('logotipo')->store('instituicao', 'public');
        } else {
            unset($dados['logotipo']);
        }

        $configuracao->update($dados);

        \App\Support\Auditoria::registar('Editar Configurações', 'configuracoes', $configuracao->id, 'Atualizou as configurações institucionais.');

        return redirect()->route('configuracoes.index')->with('success', 'Configurações atualizadas com sucesso.');
    }
}
