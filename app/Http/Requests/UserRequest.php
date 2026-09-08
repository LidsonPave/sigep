<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        $isCreate = $this->isMethod('post');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'foto' => ['nullable', 'image', 'max:2048'],
            'role_id' => ['required', 'exists:roles,id'],
            'status' => ['required', Rule::in(['ativo', 'inativo'])],
            'password' => [$isCreate ? 'required' : 'nullable', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'foto' => 'fotografia',
            'role_id' => 'perfil',
            'status' => 'estado',
            'password' => 'palavra-passe',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Já existe um utilizador registado com este e-mail.',
            'password.min' => 'A palavra-passe deve ter pelo menos 8 caracteres.',
        ];
    }
}
