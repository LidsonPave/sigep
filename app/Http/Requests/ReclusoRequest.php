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

            // Decisao D: isolamento fisico entre preventivos e condenados.
            $celaId = $this->input('cela_id');
            if ($celaId) {
                $cela = Cela::with('bloco')->find($celaId);

                $situacaoNome = $isCreate
                    ? SituacaoJuridica::find($this->input('situacao_juridica_id'))?->nome
                    : $this->route('recluso')?->situacaoJuridica?->nome;

                if ($cela && $cela->bloco && $situacaoNome && $cela->bloco->tipo_ocupacao !== $situacaoNome) {
                    $validator->errors()->add(
                        'cela_id',
                        "Esta cela pertence a um bloco destinado a {$cela->bloco->tipo_ocupacao}s, incompatível com a situação ({$situacaoNome}) do recluso. Escolha uma cela de um bloco {$situacaoNome}."
                    );
                }

                // Capacidade operacional definida pelo Administrador para esta cela.
                if ($cela) {
                    $reclusoAtualId = $this->route('recluso')?->id;
                    $ocupacaoAtual = $cela->reclusos()
                        ->when($reclusoAtualId, fn ($q) => $q->where('id', '!=', $reclusoAtualId))
                        ->count();

                    if ($ocupacaoAtual >= $cela->capacidade_maxima) {
                        $validator->errors()->add(
                            'cela_id',
                            "Esta cela já atingiu a capacidade máxima definida ({$cela->capacidade_maxima} reclusos). Escolha outra cela."
                        );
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
