<?php

namespace App\Http\Requests;

use App\Models\Cela;
use App\Models\SituacaoJuridica;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReclusoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reclusoId = $this->route('recluso')?->id;
        $isCreate = $this->isMethod('post');

        return [
            'nome_completo' => ['required', 'string', 'max:150'],
            'nome_pai' => ['nullable', 'string', 'max:150'],
            'nome_mae' => ['nullable', 'string', 'max:150'],
            'bi' => ['required', 'string', 'max:50', Rule::unique('reclusos', 'bi')->ignore($reclusoId)],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'sexo' => ['required', Rule::in(['Masculino', 'Feminino'])],
            'nacionalidade' => ['required', 'string', 'max:80'],
            'contacto' => ['nullable', 'string', 'max:30'],
            'fotografia' => ['nullable', 'image', 'max:2048'],
            'situacao_juridica_id' => [$isCreate ? 'required' : 'nullable', 'exists:situacoes_juridicas,id'],
            'cela_id' => [$isCreate ? 'required' : 'nullable', 'exists:celas,id'],
            'data_entrada' => ['required', 'date', 'before_or_equal:today'],
            'observacoes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $isCreate = $this->isMethod('post');

            if ($isCreate) {
                $situacaoId = $this->input('situacao_juridica_id');
                if ($situacaoId) {
                    $situacao = SituacaoJuridica::find($situacaoId);

                    // Um novo recluso nunca pode ser cadastrado diretamente como Libertado.
                    if ($situacao && $situacao->nome === 'Libertado') {
                        $validator->errors()->add(
                            'situacao_juridica_id',
                            'Um novo recluso não pode ser cadastrado como Libertado. Selecione Preventivo ou Condenado; a libertação é registada posteriormente através do processo judicial.'
                        );
                    }
                }
            }

            // Decisao D: isolamento fisico entre sexo + situacao juridica.
            // Logica centralizada no CompatibilidadeAlocacaoService (reutilizada
            // tambem em AlterarSituacaoJuridicaRequest, ReclusoController e
            // ProcessoJudicialController) - nao duplicar esta verificacao aqui.
            $celaId = $this->input('cela_id');
            if ($celaId) {
                $cela = Cela::with('bloco')->find($celaId);

                $sexo = $this->input('sexo');
                $situacaoNome = $isCreate
                    ? SituacaoJuridica::find($this->input('situacao_juridica_id'))?->nome
                    : $this->route('recluso')?->situacaoJuridica?->nome;

                if ($cela) {
                    $reclusoAtualId = $this->route('recluso')?->id;
                    $resultado = app(\App\Services\CompatibilidadeAlocacaoService::class)
                        ->podeAlocar($cela, $sexo, $situacaoNome, $reclusoAtualId);

                    if (! $resultado['compativel']) {
                        $validator->errors()->add('cela_id', $resultado['motivo']);
                    }
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'nome_completo' => 'nome completo',
            'nome_pai' => 'nome do pai',
            'nome_mae' => 'nome da mãe',
            'bi' => 'BI',
            'data_nascimento' => 'data de nascimento',
            'sexo' => 'sexo',
            'nacionalidade' => 'nacionalidade',
            'contacto' => 'contacto',
            'fotografia' => 'fotografia',
            'situacao_juridica_id' => 'situação jurídica',
            'cela_id' => 'cela',
            'data_entrada' => 'data de entrada',
            'observacoes' => 'observações',
        ];
    }

    public function messages(): array
    {
        return [
            'bi.unique' => 'Já existe um recluso registado com este número de BI.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'cela_id.required' => 'A cela é obrigatória no cadastro (o recluso entra sob custódia).',
        ];
    }
}
