<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome_completo', 'documento', 'contacto', 'parentesco', 'observacoes'])]
class Visitante extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'visitantes';

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }
}
