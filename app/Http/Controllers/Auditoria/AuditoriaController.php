<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('ver-auditoria');

        $query = Log::with('user');

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($acao = $request->input('acao')) {
            $query->where('acao', $acao);
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_hora', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_hora', '<=', $dataFim);
        }

        $logs = $query->orderByDesc('data_hora')->paginate(20)->withQueryString();

        $utilizadores = User::orderBy('name')->get();
        $acoesDisponiveis = Log::select('acao')->distinct()->orderBy('acao')->pluck('acao');

        return view('auditoria.index', compact('logs', 'utilizadores', 'acoesDisponiveis'));
    }
}
