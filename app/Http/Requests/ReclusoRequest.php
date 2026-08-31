<?php

namespace App\Http\Requests;

use App\Models\SituacaoJuridica;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReclusoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reclusoId = $this->route('recluso')?->id;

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
            'situacao_juridica_id' => [$this->isMethod('post') ? 'required' : 'nullable', 'exists:situacoes_juridicas,id'],
            'cela_id' => ['nullable', 'exists:celas,id'],
            'data_entrada' => ['required', 'date', 'before_or_equal:today'],
            'observacoes' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Decisao A: cela obrigatoria se a situacao juridica implicar internamento.
            $situacaoId = $this->input('situacao_juridica_id');

            if ($this->isMethod('post') && $situacaoId) {
                $situacao = SituacaoJuridica::find($situacaoId);
                if ($situacao && $situacao->nome !== 'Libertado' && ! $this->input('cela_id')) {
                    $validator->errors()->add('cela_id', 'A cela é obrigatória para reclusos internados (situação diferente de Libertado).');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'bi.unique' => 'Já existe um recluso registado com este número de BI.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
        ];
    }
}
