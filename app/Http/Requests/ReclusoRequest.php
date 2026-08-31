<?php

namespace App\Http\Requests;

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
            // situacao_juridica_id: obrigatorio so na criacao (Decisao B); no update nao se altera aqui.
            'situacao_juridica_id' => [$isCreate ? 'required' : 'nullable', 'exists:situacoes_juridicas,id'],
            // cela_id: obrigatoria no cadastro (Preventivo/Condenado implicam sempre internamento);
            // opcional na edicao (recluso ja libertado via processo pode nao ter cela).
            'cela_id' => [$isCreate ? 'required' : 'nullable', 'exists:celas,id'],
            'data_entrada' => ['required', 'date', 'before_or_equal:today'],
            'observacoes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->isMethod('post')) {
                return;
            }

            $situacaoId = $this->input('situacao_juridica_id');
            if (! $situacaoId) {
                return;
            }

            $situacao = SituacaoJuridica::find($situacaoId);

            // Um novo recluso nunca pode ser cadastrado diretamente como Libertado.
            // Essa situacao so e atingida por alteracao posterior via processo judicial.
            if ($situacao && $situacao->nome === 'Libertado') {
                $validator->errors()->add(
                    'situacao_juridica_id',
                    'Um novo recluso não pode ser cadastrado como Libertado. Selecione Preventivo ou Condenado; a libertação é registada posteriormente através do processo judicial.'
                );
            }
        });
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
