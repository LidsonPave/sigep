@extends('layouts.app')

@section('title', 'Acompanhamento de Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva / Detalhe')

@section('content')
<div class="space-y-4 max-w-3xl mx-auto">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('prisao-preventiva.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 px-2.5 py-1.5 -ml-2.5 rounded-lg transition-colors font-medium">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Voltar
    </a>

    {{-- Identidade do caso --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        @if ($prisaoPreventiva->processo->recluso->fotografia)
            <img src="{{ Storage::url($prisaoPreventiva->processo->recluso->fotografia) }}" class="h-16 w-16 rounded-full object-cover shrink-0 ring-2 ring-gray-50">
        @else
            <div class="h-16 w-16 rounded-full bg-navy-900 flex items-center justify-center text-white font-semibold text-lg shrink-0 ring-2 ring-gray-50">
                {{ strtoupper(substr($prisaoPreventiva->processo->recluso->nome_completo, 0, 1)) }}
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <a href="{{ route('reclusos.show', $prisaoPreventiva->processo->recluso) }}" class="text-base font-semibold text-gray-900 hover:text-brand-600 truncate block">
                {{ $prisaoPreventiva->processo->recluso->nome_completo }}
            </a>
            <p class="text-xs text-gray-500 truncate mt-0.5">
                <a href="{{ route('processos.show', $prisaoPreventiva->processo) }}" class="hover:text-brand-600">{{ $prisaoPreventiva->processo->numero_processo }}</a>
                &middot; {{ $prisaoPreventiva->processo->crime_descricao }}
            </p>
        </div>
    </div>

    {{-- Estado atual: elemento visual mais importante da tela --}}
    @php
        $corEstado = match($calculo['estado']) {
            'encerrado' => 'bg-gray-50 border-gray-200 text-gray-700',
            'vencido' => 'bg-red-50 border-red-200 text-red-800',
            'proximo' => 'bg-orange-50 border-orange-200 text-orange-800',
            'dentro_prazo' => 'bg-green-50 border-green-200 text-green-800',
            default => 'bg-amber-50 border-amber-200 text-amber-800',
        };
        $iconeEstado = match($calculo['estado']) {
            'encerrado' => 'check-circle',
            'vencido' => 'alert-circle',
            'proximo' => 'alert-triangle',
            'dentro_prazo' => 'check-circle',
            default => 'info',
        };
        $iconeBgEstado = match($calculo['estado']) {
            'encerrado' => 'bg-gray-100',
            'vencido' => 'bg-red-100',
            'proximo' => 'bg-orange-100',
            'dentro_prazo' => 'bg-green-100',
            default => 'bg-amber-100',
        };
    @endphp
    <div class="rounded-2xl border-2 p-5 {{ $corEstado }}">
        <div class="flex items-start gap-3.5">
            <div class="h-12 w-12 rounded-full {{ $iconeBgEstado }} flex items-center justify-center shrink-0">
                <i data-lucide="{{ $iconeEstado }}" class="h-6 w-6"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xl font-bold leading-tight">{{ $calculo['estadoLabel'] }}</p>
                <p class="text-sm opacity-80 mt-0.5">{{ $calculo['fase'] }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mt-4 pt-4 border-t border-current/15">
            <div>
                <p class="text-[11px] uppercase tracking-wide opacity-60 font-medium">{{ $prisaoPreventiva->encerrada ? 'Data de término' : 'Limite' }}</p>
                <p class="text-base font-bold mt-0.5">{{ $prisaoPreventiva->encerrada ? $prisaoPreventiva->data_fim->format('d/m/Y') : ($calculo['dataLimite'] ? $calculo['dataLimite']->format('d/m/Y') : '—') }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide opacity-60 font-medium">
                    {{ $calculo['dataLimite'] ? ($calculo['diasRestantes'] >= 0 ? 'Dias Restantes' : 'Dias em Atraso') : 'Dias Decorridos' }}
                </p>
                <p class="text-base font-bold mt-0.5">
                    {{ $calculo['dataLimite'] ? abs($calculo['diasRestantes']) : $calculo['diasDecorridos'] }}
                </p>
            </div>
        </div>
    </div>

    {{-- Registar Acontecimento: acao principal --}}
    @if (! $prisaoPreventiva->encerrada)
    @can('update', $prisaoPreventiva)
    <button type="button" id="btn-abrir-modal-acontecimento"
            class="w-full inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold px-4 py-3 rounded-xl shadow-sm transition-colors min-h-[48px]">
        <i data-lucide="plus" class="h-4 w-4"></i>
        Registar Acontecimento
    </button>

    <div id="modal-acontecimento" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
            <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-gray-800">Registar Acontecimento</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Escolhe o que aconteceu; a fase e o prazo são recalculados automaticamente.</p>
                </div>
                <button type="button" id="btn-fechar-modal-acontecimento" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
                </button>
            </div>

            <div class="px-5 py-5 overflow-y-auto">
                <form method="POST" action="{{ route('prisao-preventiva.acontecimento', $prisaoPreventiva) }}" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">O que aconteceu? *</label>
                        <select name="tipo_acontecimento" id="tipo_acontecimento_select"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            <option value="">Selecione</option>
                            <option value="deducao_acusacao" {{ old('tipo_acontecimento') === 'deducao_acusacao' ? 'selected' : '' }}>Dedução da Acusação</option>
                            <option value="notificacao_acusacao" {{ old('tipo_acontecimento') === 'notificacao_acusacao' ? 'selected' : '' }}>Notificação da Acusação</option>
                            <option value="despacho_pronuncia" {{ old('tipo_acontecimento') === 'despacho_pronuncia' ? 'selected' : '' }}>Despacho de Pronúncia</option>
                            <option value="excepcional_complexidade" {{ old('tipo_acontecimento') === 'excepcional_complexidade' ? 'selected' : '' }}>Excepcional Complexidade Declarada</option>
                            <option value="condenacao_1a_instancia" {{ old('tipo_acontecimento') === 'condenacao_1a_instancia' ? 'selected' : '' }}>Condenação em 1ª Instância</option>
                            <option value="encerramento" {{ old('tipo_acontecimento') === 'encerramento' ? 'selected' : '' }}>Término da Prisão Preventiva</option>
                        </select>
                        @error('tipo_acontecimento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grupo-acontecimento hidden" data-tipo="deducao_acusacao">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data da Dedução da Acusação</label>
                        <input type="date" name="data_deducao_acusacao" value="{{ old('data_deducao_acusacao') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        @error('data_deducao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grupo-acontecimento hidden space-y-2" data-tipo="notificacao_acusacao">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data da Notificação da Acusação</label>
                        <input type="date" name="data_notificacao_acusacao" value="{{ old('data_notificacao_acusacao') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        @error('data_notificacao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
                            <input type="checkbox" name="ha_audiencia_preliminar" value="1" checked class="rounded border-gray-300 text-brand-600">
                            Há lugar a audiência preliminar
                        </label>
                    </div>

                    <div class="grupo-acontecimento hidden" data-tipo="despacho_pronuncia">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data do Despacho de Pronúncia</label>
                        <input type="date" name="data_despacho_pronuncia" value="{{ old('data_despacho_pronuncia') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        <p class="text-xs text-gray-400 mt-1">A partir daqui deixa de haver prazo legal máximo (acompanhamento passa a "sem prazo definido").</p>
                        @error('data_despacho_pronuncia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grupo-acontecimento hidden" data-tipo="excepcional_complexidade">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data da Declaração de Excepcional Complexidade</label>
                        <input type="date" name="data_declaracao_complexidade" value="{{ old('data_declaracao_complexidade') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        <p class="text-xs text-gray-400 mt-1">Eleva o prazo legal aplicável (12/16 meses).</p>
                        @error('data_declaracao_complexidade')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grupo-acontecimento hidden space-y-2" data-tipo="condenacao_1a_instancia">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data da Sentença de 1ª Instância</label>
                        <input type="date" name="data_sentenca_1a_instancia" value="{{ old('data_sentenca_1a_instancia') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        @error('data_sentenca_1a_instancia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pena Fixada (meses)</label>
                        <input type="number" min="1" name="pena_fixada_meses" value="{{ old('pena_fixada_meses') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                        @error('pena_fixada_meses')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
                            <input type="checkbox" name="em_recurso" value="1" checked class="rounded border-gray-300 text-brand-600">
                            Processo em recurso
                        </label>
                    </div>

                    <div class="grupo-acontecimento hidden space-y-3" data-tipo="encerramento">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Data de término *</label>
                            <input type="date" name="data_fim" value="{{ old('data_fim') }}" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                            @error('data_fim')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Motivo do término *</label>
                            <select name="motivo_encerramento" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                                <option value="">Seleccione</option>
                                @foreach (\App\Models\PrisaoPreventiva::MOTIVOS_ENCERRAMENTO as $valor => $rotulo)
                                    <option value="{{ $valor }}" {{ old('motivo_encerramento') === $valor ? 'selected' : '' }}>{{ $rotulo }}</option>
                                @endforeach
                            </select>
                            @error('motivo_encerramento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Referência da decisão *</label>
                            <input type="text" name="referencia_encerramento" maxlength="255" value="{{ old('referencia_encerramento') }}" placeholder="Número do despacho, mandado ou decisão" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                            @error('referencia_encerramento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cela após a alteração (se necessária)</label>
                            <select name="cela_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                                <option value="">Manter a cela actual, se compatível</option>
                                @foreach ($celasDisponiveis as $cela)
                                    <option value="{{ $cela->id }}" {{ old('cela_id') == $cela->id ? 'selected' : '' }}>{{ $cela->bloco->nome }}-{{ $cela->numero }} · {{ $cela->bloco->tipo_ocupacao }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Se houver outro processo activo, o recluso pode manter-se detido. Uma condenação definitiva pode exigir transferência.</p>
                            @error('cela_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                            <textarea name="observacoes_encerramento" rows="2" maxlength="3000" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">{{ old('observacoes_encerramento') }}</textarea>
                            @error('observacoes_encerramento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <label class="flex items-start gap-2 text-sm text-gray-600">
                            <input type="checkbox" name="confirmar_encerramento" value="1" {{ old('confirmar_encerramento') ? 'checked' : '' }} class="mt-1">
                            Confirmo o término com base na decisão indicada. O acompanhamento ficará apenas disponível para consulta.
                        </label>
                        @error('confirmar_encerramento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                        <button type="button" id="btn-cancelar-modal-acontecimento" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                            Cancelar
                        </button>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                            <i data-lucide="save" class="h-4 w-4"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
    @endif

    @if ($prisaoPreventiva->encerrada)
    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Término da Prisão Preventiva</h3>
        <dl class="space-y-3 text-sm">
            <div><dt class="text-xs text-gray-500">Motivo</dt><dd class="text-gray-800">{{ $prisaoPreventiva->motivo_encerramento_label }}</dd></div>
            <div><dt class="text-xs text-gray-500">Referência da decisão</dt><dd class="text-gray-800 break-words">{{ $prisaoPreventiva->referencia_encerramento }}</dd></div>
            <div><dt class="text-xs text-gray-500">Registado por</dt><dd class="text-gray-800">{{ $prisaoPreventiva->encerradoPor?->name ?? 'Utilizador indisponível' }}</dd></div>
            @if ($prisaoPreventiva->observacoes_encerramento)
            <div><dt class="text-xs text-gray-500">Observações</dt><dd class="text-gray-800 break-words">{{ $prisaoPreventiva->observacoes_encerramento }}</dd></div>
            @endif
        </dl>
        <p class="text-xs text-gray-500 mt-4">O histórico foi preservado. Este acompanhamento deixou de gerar alertas activos.</p>
    </div>
    @endif

    {{-- Linha do Tempo --}}
    @php
        $etapas = collect([
            ['titulo' => 'Início da Prisão Preventiva', 'data' => $prisaoPreventiva->data_inicio],
            ['titulo' => 'Dedução da Acusação', 'data' => $prisaoPreventiva->data_deducao_acusacao],
            ['titulo' => 'Notificação da Acusação', 'data' => $prisaoPreventiva->data_notificacao_acusacao],
            ['titulo' => 'Despacho de Pronúncia', 'data' => $prisaoPreventiva->data_despacho_pronuncia],
        ]);
        if ($prisaoPreventiva->excepcional_complexidade) {
            $etapas->push(['titulo' => 'Excepcional Complexidade Declarada', 'data' => $prisaoPreventiva->data_declaracao_complexidade]);
        }
        if ($prisaoPreventiva->data_sentenca_1a_instancia) {
            $etapas->push(['titulo' => 'Sentença de 1ª Instância'.($prisaoPreventiva->em_recurso ? ' (Em Recurso)' : ''), 'data' => $prisaoPreventiva->data_sentenca_1a_instancia]);
        }
        if ($prisaoPreventiva->encerrada) {
            $etapas = $etapas->filter(fn ($etapa) => $etapa['data'])->values();
            $etapas->push(['titulo' => 'Término da Prisão Preventiva', 'data' => $prisaoPreventiva->data_fim]);
        }
        $primeiroPendenteMarcado = false;
    @endphp

    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="git-commit-horizontal" class="h-3.5 w-3.5"></i>
            Linha do Tempo
        </h3>
        @foreach ($etapas as $etapa)
            @php
                $feito = (bool) $etapa['data'];
                $atual = ! $prisaoPreventiva->encerrada && ! $feito && ! $primeiroPendenteMarcado;
                if ($atual) { $primeiroPendenteMarcado = true; }
            @endphp
            <div class="flex gap-3">
                <div class="flex flex-col items-center">
                    <div class="h-3.5 w-3.5 rounded-full shrink-0 {{ $feito ? 'bg-brand-600' : ($atual ? 'bg-amber-500 ring-4 ring-amber-100' : 'bg-gray-300') }}"></div>
                    @if (! $loop->last)
                        <div class="w-0.5 flex-1 {{ $feito ? 'bg-brand-200' : 'bg-gray-200' }} my-1" style="min-height: 1.75rem;"></div>
                    @endif
                </div>
                <div class="{{ $loop->last ? 'pb-0' : 'pb-4' }}">
                    <p class="text-sm font-medium {{ $feito ? 'text-gray-800' : ($atual ? 'text-amber-700' : 'text-gray-400') }} flex items-center gap-1.5">
                        {{ $etapa['titulo'] }}
                        @if ($atual)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-700">ATUAL</span>
                        @endif
                    </p>
                    <p class="text-xs {{ $feito ? 'text-gray-500' : 'text-gray-300' }} mt-0.5">
                        {{ $etapa['data'] ? $etapa['data']->format('d/m/Y') : 'Pendente' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Informacoes Juridicas --}}
    <details class="bg-white rounded-xl border border-gray-200 overflow-hidden group">
        <summary class="p-4 sm:p-5 text-sm font-semibold text-gray-700 cursor-pointer flex items-center justify-between select-none hover:bg-gray-50/60 transition-colors">
            <span class="flex items-center gap-2"><i data-lucide="scale" class="h-4 w-4 text-gray-400"></i> Informações Jurídicas</span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-gray-400 transition-transform group-open:rotate-180"></i>
        </summary>
        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-0 border-t border-gray-100">
            <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm mt-4">
                <div>
                    <dt class="text-xs text-gray-500">Enquadramento Especial</dt>
                    <dd class="text-gray-800 font-medium mt-0.5">
                        @switch($prisaoPreventiva->categoria_especial)
                            @case('terrorismo_violenta_organizada') Terrorismo / Violenta / Organizada @break
                            @case('pena_superior_8_anos') Pena máx. superior a 8 anos @break
                            @default Nenhum
                        @endswitch
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Audiência Preliminar</dt>
                    <dd class="text-gray-800 font-medium mt-0.5">{{ $prisaoPreventiva->ha_audiencia_preliminar ? 'Sim' : 'Não' }}</dd>
                </div>
                @if ($prisaoPreventiva->em_recurso)
                <div class="col-span-2">
                    <dt class="text-xs text-gray-500">Pena Fixada (1ª Instância)</dt>
                    <dd class="text-gray-800 font-medium mt-0.5">{{ $prisaoPreventiva->pena_fixada_meses }} meses</dd>
                </div>
                @endif
            </dl>
            @if ($calculo['notaExtra'])
                <p class="text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100">{{ $calculo['notaExtra'] }}</p>
            @endif
            @if ($prisaoPreventiva->observacoes)
                <p class="text-sm text-gray-500 mt-3">{{ $prisaoPreventiva->observacoes }}</p>
            @endif
            @if (! $prisaoPreventiva->encerrada)
            @can('update', $prisaoPreventiva)
            <a href="{{ route('prisao-preventiva.edit', $prisaoPreventiva) }}" class="inline-flex items-center gap-1.5 text-xs text-brand-600 hover:text-brand-700 font-medium mt-4">
                <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Editar Data de Início / Enquadramento
            </a>
            @endcan
            @endif
        </div>
    </details>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnAbrir = document.getElementById('btn-abrir-modal-acontecimento');
    const modal = document.getElementById('modal-acontecimento');
    const btnFechar = document.getElementById('btn-fechar-modal-acontecimento');
    const btnCancelar = document.getElementById('btn-cancelar-modal-acontecimento');

    if (btnAbrir && modal) {
        btnAbrir.addEventListener('click', () => modal.classList.remove('hidden'));
    }
    function fechar() { if (modal) modal.classList.add('hidden'); }
    btnFechar?.addEventListener('click', fechar);
    btnCancelar?.addEventListener('click', fechar);
    modal?.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
    });

    const select = document.getElementById('tipo_acontecimento_select');
    const grupos = document.querySelectorAll('.grupo-acontecimento');
    function atualizarGrupos() {
        const tipo = select ? select.value : '';
        grupos.forEach(g => {
            const ativo = g.dataset.tipo === tipo;
            g.classList.toggle('hidden', !ativo);
            g.querySelectorAll('input, select, textarea').forEach(el => el.disabled = !ativo);
        });
    }
    if (select) {
        select.addEventListener('change', atualizarGrupos);
        atualizarGrupos();
    }

    if (window.flatpickr) {
        flatpickr('.data-pt', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }
});
</script>
@endsection
