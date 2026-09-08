<?php

namespace App\Http\Requests;

use App\Models\Visitante;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class VisitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'visitante_id' => ['nullable', 'exists:visitantes,id'],
            'visitante_nome' => ['nullable', 'string', 'max:150'],
            'visitante_documento' => ['nullable', 'string', 'max:50'],
            'visitante_contacto' => ['nullable', 'string', 'max:30'],
            'visitante_parentesco' => ['nullable', 'string', 'max:80'],
            // Registo de visita, nao agendamento: so hoje, ontem ou anteontem.
            'data_visita' => [
                'required',
                'date',
                'after_or_equal:' . now()->subDays(2)->toDateString(),
                'before_or_equal:today',
            ],
            'hora_entrada' => ['required'],
            'hora_saida' => ['nullable'],
            'observacoes' => ['nullable', 'string'],
        ];

        if ($this->isMethod('post')) {
            $rules['recluso_id'] = ['required', 'exists:reclusos,id'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $temExistente = filled($this->input('visitante_id'));
            $temNovo = filled($this->input('visitante_nome')) || filled($this->input('visitante_documento'));

            if (! $temExistente && ! $temNovo) {
                $validator->errors()->add('visitante_id', 'Selecione um visitante existente ou registe um novo.');
            }

            if ($temExistente && $temNovo) {
                $validator->errors()->add('visitante_id', 'Selecione apenas uma opção: visitante existente OU novo visitante.');
            }

            if (! $temExistente && $temNovo && blank($this->input('visitante_nome'))) {
                $validator->errors()->add('visitante_nome', 'O nome do novo visitante é obrigatório.');
            }

            if (! $temExistente && $temNovo && blank($this->input('visitante_documento'))) {
                $validator->errors()->add('visitante_documento', 'O documento do novo visitante é obrigatório.');
            }

            // Decisao (pedido do utilizador): evitar visitantes duplicados. Se o documento
            // ja existir, pede para pesquisar e selecionar em vez de criar um novo registo.
            if (! $temExistente && $temNovo && filled($this->input('visitante_documento'))) {
                $duplicado = Visitante::where('documento', $this->input('visitante_documento'))->exists();
                if ($duplicado) {
                    $validator->errors()->add(
                        'visitante_documento',
                        'Já existe um visitante registado com este documento. Pesquise pelo nome ou BI e selecione-o em vez de criar um novo.'
                    );
                }
            }

            $entrada = $this->input('hora_entrada');
            $saida = $this->input('hora_saida');
            if ($entrada && $saida && $saida <= $entrada) {
                $validator->errors()->add('hora_saida', 'A hora de saída deve ser posterior à hora de entrada.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'visitante_id' => 'visitante',
            'visitante_nome' => 'nome do visitante',
            'visitante_documento' => 'documento do visitante',
            'visitante_contacto' => 'contacto do visitante',
            'visitante_parentesco' => 'parentesco',
            'data_visita' => 'data da visita',
            'hora_entrada' => 'hora de entrada',
            'hora_saida' => 'hora de saída',
            'observacoes' => 'observações',
            'recluso_id' => 'recluso',
        ];
    }

    public function messages(): array
    {
        return [
            'data_visita.before_or_equal' => 'A data da visita não pode ser no futuro.',
            'data_visita.after_or_equal' => 'A data da visita não pode ser anterior a 2 dias atrás — este módulo regista visitas já realizadas (hoje, ontem ou anteontem), não agenda visitas futuras.',
        ];
    }
}
