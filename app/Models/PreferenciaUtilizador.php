<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tema',
    'tamanho_fonte',
    'alertas_visuais',
    'som_alertas_criticos',
    'bloqueio_automatico_minutos',
])]
class PreferenciaUtilizador extends Model
{
    protected $table = 'preferencias_utilizador';

    protected function casts(): array
    {
        return [
            'alertas_visuais' => 'boolean',
            'som_alertas_criticos' => 'boolean',
            'bloqueio_automatico_minutos' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Preferencias do utilizador autenticado, criadas com defaults na primeira vez.
     */
    public static function doUtilizador(User $user): self
    {
        return static::firstOrCreate(['user_id' => $user->id]);
    }
}
